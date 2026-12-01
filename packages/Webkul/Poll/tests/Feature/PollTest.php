<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Webkul\Core\Models\SubscribersList;
use Webkul\Poll\Mail\VerificationCode;
use Webkul\Poll\Models\Poll;
use Webkul\Poll\Models\PollVote;

it('shows the poll page with the email verification step', function () {
    $poll = Poll::factory()->hasOptions(3)->create(['status' => 1]);

    $this->get(route('shop.poll.view', $poll->slug))
        ->assertOk()
        ->assertSee($poll->question)
        ->assertSee(trans('poll::app.shop.poll.verify-intro'));
});

it('returns 404 for a disabled poll', function () {
    $poll = Poll::factory()->hasOptions(2)->create(['status' => 0]);

    $this->get(route('shop.poll.view', $poll->slug))->assertNotFound();
});

it('sends a verification code and verifies the email with it', function () {
    Mail::fake();

    $poll = Poll::factory()->hasOptions(2)->create();

    $this->post(route('shop.poll.send_code', $poll->slug), ['email' => 'voter@example.com'])
        ->assertRedirect()
        ->assertSessionHas('success');

    Mail::assertQueued(VerificationCode::class, fn ($mail) => $mail->poll->is($poll));

    $code = Cache::get('poll_verification_code_'.md5('voter@example.com'));

    $this->assertNotNull($code);

    $this->post(route('shop.poll.check_code', $poll->slug), ['code' => $code])
        ->assertRedirect();

    expect(session('poll_verified_email'))->toBe('voter@example.com');
});

it('rejects a wrong verification code', function () {
    Mail::fake();

    $poll = Poll::factory()->hasOptions(2)->create();

    $this->post(route('shop.poll.send_code', $poll->slug), ['email' => 'voter@example.com']);

    $this->post(route('shop.poll.check_code', $poll->slug), ['code' => '000000'])
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(session('poll_verified_email'))->toBeNull();
});

it('opts new subscribers into the newsletter for future polls, current vote counts once', function () {
    $poll = Poll::factory()->hasOptions(2)->create();

    $option = $poll->options->first();

    session(['poll_verified_email' => 'voter@example.com']);

    $this->post(route('shop.poll.vote', $poll->slug), [
        'option_id' => $option->id,
        'newsletter_choice' => 'yes',
    ])->assertRedirect()->assertSessionHas('success');

    expect(PollVote::where('poll_id', $poll->id)->where('email', 'voter@example.com')->count())->toBe(1);

    expect(PollVote::where('poll_id', $poll->id)->first()->weight)->toBe(1);

    $this->assertDatabaseHas('subscribers_list', [
        'email' => 'voter@example.com',
        'is_subscribed' => 1,
    ]);
});

it('still asks subscribed-after-creation voters for a choice and counts them once', function () {
    $poll = Poll::factory()->hasOptions(2)->create();

    SubscribersList::create([
        'email' => 'late@example.com',
        'is_subscribed' => 1,
        'token' => uniqid(),
        'channel_id' => core()->getCurrentChannel()->id,
    ]);

    // subscriber created after the poll
    Poll::query()->whereKey($poll->id)->update(['created_at' => now()->subDay()]);

    session(['poll_verified_email' => 'late@example.com']);

    $this->post(route('shop.poll.vote', $poll->slug), ['option_id' => $poll->options->first()->id])
        ->assertRedirect()
        ->assertSessionHasErrors();

    $this->post(route('shop.poll.vote', $poll->slug), [
        'option_id' => $poll->options->first()->id,
        'newsletter_choice' => 'yes',
    ])->assertRedirect();

    expect(PollVote::where('poll_id', $poll->id)->first()->weight)->toBe(1);
});

it('registers a normal vote when declining the newsletter', function () {
    $poll = Poll::factory()->hasOptions(2)->create();

    session(['poll_verified_email' => 'voter@example.com']);

    $this->post(route('shop.poll.vote', $poll->slug), [
        'option_id' => $poll->options->first()->id,
        'newsletter_choice' => 'no',
    ])->assertRedirect();

    expect(PollVote::where('poll_id', $poll->id)->first()->weight)->toBe(1);

    $this->assertDatabaseMissing('subscribers_list', ['email' => 'voter@example.com']);
});

it('requires an explicit newsletter choice', function () {
    $poll = Poll::factory()->hasOptions(2)->create();

    session(['poll_verified_email' => 'voter@example.com']);

    $this->post(route('shop.poll.vote', $poll->slug), ['option_id' => $poll->options->first()->id])
        ->assertRedirect()
        ->assertSessionHasErrors();

    expect(PollVote::where('poll_id', $poll->id)->count())->toBe(0);
});

it('gives a double vote weight to newsletter subscribers without asking', function () {
    $poll = Poll::factory()->hasOptions(2)->create();

    SubscribersList::create([
        'email' => 'sub@example.com',
        'is_subscribed' => 1,
        'channel_id' => core()->getCurrentChannel()->id,
    ]);

    session(['poll_verified_email' => 'sub@example.com']);

    $this->post(route('shop.poll.vote', $poll->slug), ['option_id' => $poll->options->first()->id])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(PollVote::where('poll_id', $poll->id)->first()->weight)->toBe(2);
});

it('rejects a second vote from the same email', function () {
    $poll = Poll::factory()->hasOptions(2)->create();

    session(['poll_verified_email' => 'voter@example.com']);

    $this->post(route('shop.poll.vote', $poll->slug), [
        'option_id' => $poll->options->first()->id,
        'newsletter_choice' => 'no',
    ]);

    $this->post(route('shop.poll.vote', $poll->slug), [
        'option_id' => $poll->options->last()->id,
        'newsletter_choice' => 'no',
    ])->assertRedirect()->assertSessionHas('error');

    expect(PollVote::where('poll_id', $poll->id)->count())->toBe(1);
});

it('rejects a vote without a verified email', function () {
    $poll = Poll::factory()->hasOptions(2)->create();

    $this->post(route('shop.poll.vote', $poll->slug), [
        'option_id' => $poll->options->first()->id,
        'newsletter_choice' => 'no',
    ])->assertRedirect()->assertSessionHas('error');

    expect(PollVote::where('poll_id', $poll->id)->count())->toBe(0);
});

it('rejects an option from another poll', function () {
    $poll = Poll::factory()->hasOptions(2)->create();

    $otherOption = Poll::factory()->hasOptions(1)->create()->options->first();

    session(['poll_verified_email' => 'voter@example.com']);

    $this->post(route('shop.poll.vote', $poll->slug), [
        'option_id' => $otherOption->id,
        'newsletter_choice' => 'no',
    ])->assertRedirect()->assertSessionHasErrors();

    expect(PollVote::where('poll_id', $poll->id)->count())->toBe(0);
});

it('shows results to everyone once the poll has ended, and blocks voting', function () {
    $poll = Poll::factory()->hasOptions(2)->create(['ends_at' => now()->subDay()]);

    PollVote::create([
        'poll_id' => $poll->id,
        'poll_option_id' => $poll->options->first()->id,
        'email' => 'someone@example.com',
        'channel_id' => core()->getCurrentChannel()->id,
        'weight' => 3,
    ]);

    $page = $this->get(route('shop.poll.view', $poll->slug))
        ->assertOk()
        ->assertSee(trans('poll::app.shop.poll.poll-ended'));

    expect($page->getContent())->toContain('100%');

    // voting is closed
    session(['poll_verified_email' => 'late@example.com']);

    $this->post(route('shop.poll.vote', $poll->slug), ['option_id' => $poll->options->first()->id])
        ->assertNotFound();
});
