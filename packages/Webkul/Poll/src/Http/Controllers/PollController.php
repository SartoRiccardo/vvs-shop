<?php

namespace Webkul\Poll\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use Webkul\Core\Repositories\SubscribersListRepository;
use Webkul\Poll\Mail\VerificationCode;
use Webkul\Poll\Models\Poll;
use Webkul\Poll\Repositories\PollVoteRepository;
use Webkul\Shop\Http\Controllers\Controller;

class PollController extends Controller
{
    /**
     * Session keys.
     */
    public const VERIFIED_EMAIL_KEY = 'poll_verified_email';

    public const PENDING_EMAIL_KEY = 'poll_pending_email';

    /**
     * Create a controller instance.
     */
    public function __construct(
        protected SubscribersListRepository $subscribersListRepository,
        protected PollVoteRepository $pollVoteRepository
    ) {}

    /**
     * Show the poll page.
     */
    public function view(string $slug)
    {
        // Dev shortcut: /poll/{slug}?verified=you@example.com skips verification (local only).
        if (app()->environment('local') && request()->filled('verified')) {
            session([self::VERIFIED_EMAIL_KEY => request()->query('verified')]);

            return redirect()->route('shop.poll.view', $slug);
        }

        if (request()->boolean('forget')) {
            session()->forget([self::VERIFIED_EMAIL_KEY, self::PENDING_EMAIL_KEY]);

            return redirect()->route('shop.poll.view', $slug);
        }

        $poll = $this->findPoll($slug, allowEnded: true);

        $pollEnded = $poll->ended;

        $voterEmail = session(self::VERIFIED_EMAIL_KEY);

        $voted = $voterEmail
            ? $poll->votes()->where('email', $voterEmail)->exists()
            : false;

        // Any current subscriber skips the newsletter question entirely;
        // only pre-poll subscribers additionally get the double-vote note.
        $subscribed = $voterEmail
            ? (bool) $this->subscribersListRepository->findOneWhere(['email' => $voterEmail, 'is_subscribed' => 1])
            : false;

        // Results become public only once the poll has ended. Until then no
        // one — not even voters — gets to see the standings.
        $results = null;

        if ($pollEnded) {
            $total = $poll->options->sum(fn ($option) => $option->votes->sum('weight'));

            $results = $poll->options
                ->map(fn ($option) => (object) [
                    'label' => $option->label,
                    'image' => $option->image,
                    'votes' => $option->votes->sum('weight'),
                    'percentage' => $total
                        ? round($option->votes->sum('weight') * 100 / $total)
                        : 0,
                ])
                ->sortByDesc('votes')
                ->values();
        }

        // Results are never computed, shown, or exposed anywhere — voters must not
        // see the poll status. Voters only get a personalized reveal of their pick.
        $votedOption = $voterEmail
            ? $poll->votes()->where('email', $voterEmail)->first()?->option
            : null;

        return view('poll::shop.index', [
            'poll' => $poll,
            'pollEnded' => $pollEnded,
            'results' => $results,
            'voterEmail' => $voterEmail,
            'voted' => $voted,
            'votedOption' => $votedOption,
            'pendingEmail' => session(self::PENDING_EMAIL_KEY),
            'subscribed' => $voterEmail
                ? (bool) $this->subscribersListRepository->findOneWhere(['email' => $voterEmail, 'is_subscribed' => 1])
                : false,
            'countsDouble' => $subscribed && $this->subscribedBefore($voterEmail, $poll),
            'subscribed' => $subscribed,
            'oauthProviders' => $this->enabledOauthProviders(),
        ]);
    }

    /**
     * Send a verification code to the given email.
     */
    public function sendCode(string $slug)
    {
        $poll = $this->findPoll($slug);

        $this->validate(request(), ['email' => 'required|email']);

        $email = strtolower(request()->input('email'));

        $cacheKey = 'poll_verification_code_'.md5($email);

        // ponytail: single in-flight code per email; per-IP throttle if abuse shows up
        if (Cache::has($cacheKey)) {
            session()->flash('info', $poll->copy('code_already_sent'));

            return redirect()->route('shop.poll.view', $slug);
        }

        $code = random_int(100000, 999999);

        Cache::put($cacheKey, $code, now()->addMinutes(15));

        Mail::to($email)->send(new VerificationCode($code, $poll, $email));

        session([self::PENDING_EMAIL_KEY => $email]);

        session()->flash('success', $poll->copy('code_sent'));

        return redirect()->route('shop.poll.view', $slug);
    }

    /**
     * Verify the submitted code and mark the email as verified.
     */
    public function checkCode(string $slug)
    {
        $poll = $this->findPoll($slug);

        $email = session(self::PENDING_EMAIL_KEY);

        $cacheKey = 'poll_verification_code_'.md5($email ?? '');

        $cached = Cache::get($cacheKey);

        if (! $email || ! $cached || ! hash_equals((string) $cached, (string) request()->input('code'))) {
            session()->flash('error', $poll->copy('code_invalid'));

            return redirect()->route('shop.poll.view', $slug);
        }

        session([self::VERIFIED_EMAIL_KEY => $email]);

        session()->forget(self::PENDING_EMAIL_KEY);

        Cache::forget($cacheKey);

        session()->flash('success', $this->copyFor($poll, 'email_verified'));

        return redirect()->route('shop.poll.view', $slug);
    }

    /**
     * Register the vote.
     */
    public function vote(string $slug)
    {
        $poll = $this->findPoll($slug);

        $this->validate(request(), [
            'option_id' => [
                'required',
                function ($attribute, $value, $fail) use ($poll) {
                    if ($poll->options->where('id', $value)->isEmpty()) {
                        $fail($poll->copy('option_invalid'));
                    }
                },
            ],
        ]);

        $email = session(self::VERIFIED_EMAIL_KEY);

        if (! $email) {
            session()->flash('error', $poll->copy('verify_first'));

            return redirect()->route('shop.poll.view', $slug);
        }

        if ($poll->votes()->where('email', $email)->exists()) {
            session()->flash('error', $poll->copy('already_voted'));

            return redirect()->route('shop.poll.view', $slug);
        }

        // Any current subscriber skips the newsletter opt-in entirely. Only
        // subscribers from BEFORE the poll was created get a double vote —
        // that's the deal advertised in the opt-in copy ("future polls").
        // New subscribers join for the future; this vote always counts once.
        $subscriber = $this->subscribersListRepository->findOneWhere([
            'email' => $email,
            'is_subscribed' => 1,
        ]);

        if (! $subscriber) {
            $this->validate(request(), ['newsletter_choice' => ['required', 'in:yes,no']]);

            if (request()->input('newsletter_choice') === 'yes') {
                $this->subscribeIfNeeded($email);
            }
        }

        $countsDouble = $subscriber
            && ! $subscriber->created_at->greaterThan($poll->created_at);

        $this->pollVoteRepository->create([
            'poll_id' => $poll->id,
            'poll_option_id' => request()->input('option_id'),
            'email' => $email,
            'customer_id' => auth()->guard('customer')->id(),
            'channel_id' => core()->getCurrentChannel()->id,
            'weight' => $countsDouble ? 2 : 1,
        ]);

        session()->flash('success', $poll->copy('vote_registered'));

        return redirect()->route('shop.poll.view', $slug);
    }

    /**
     * Redirect to the OAuth provider.
     */
    public function oauthRedirect(string $provider, string $slug)
    {
        if (! in_array($provider, $this->enabledOauthProviders())) {
            abort(404);
        }

        session(['poll_oauth_poll' => $slug]);

        return Socialite::driver($provider)
            ->redirectUrl(route('shop.poll.oauth_callback', ['provider' => $provider]))
            ->redirect();
    }

    /**
     * Throwaway X OAuth bisection page, local only.
     */
    public function oauthDebug()
    {
        abort_unless(app()->isLocal(), 404);

        $clientId = core()->getConfigData('customer.settings.social_login.twitter_client_id');
        $redirect = 'http://localhost/poll/oauth/twitter/callback';
        $challenge = 'hF-npqK_ELZIRhBb6CPp0G5M1VaAsvKeQgwwNUjLKIw';

        $variants = [
            'H: full scopes, PROD redirect_uri (smallplushies.com)' => [
                'scope' => 'users.read users.email tweet.read',
                'state' => 'dbgProdRedirect',
                'redirect_uri' => 'https://smallplushies.com/poll/oauth/twitter/callback',
            ],
        ];

        $variants += [
            'A: CURRENT FAILING (full scopes, alpha state)' => [
                'scope' => 'users.read users.email tweet.read',
                'state' => 'N5ycq7F2Lu8yq00iT9DvFZ4JE6wDpDoCj3uaMG3J',
            ],
            'B: full scopes + offline.access' => [
                'scope' => 'tweet.read users.read users.email offline.access',
                'state' => 'dbgOfflineAccessAlpha',
            ],
            'C: no tweet.read' => [
                'scope' => 'users.read users.email',
                'state' => 'dbgNoTweetRead',
            ],
            'D: no email' => [
                'scope' => 'users.read tweet.read',
                'state' => 'dbgNoEmail',
            ],
            'E: full scopes, NUMERIC state (X regression repro)' => [
                'scope' => 'users.read users.email tweet.read',
                'state' => '388136898008186883',
            ],
            'F: users.read only (known good)' => [
                'scope' => 'users.read',
                'state' => 'dbgMinimalGood',
            ],
            'G: users.email ONLY' => [
                'scope' => 'users.email',
                'state' => 'dbgEmailOnly',
            ],
        ];

        $urls = [];

        foreach ($variants as $label => $variant) {
            $urls[$label] = 'https://x.com/i/oauth2/authorize?'.http_build_query([
                'client_id' => $clientId,
                'redirect_uri' => $variant['redirect_uri'] ?? $redirect,
                'scope' => $variant['scope'],
                'response_type' => 'code',
                'state' => $variant['state'],
                'code_challenge' => $challenge,
                'code_challenge_method' => 'S256',
            ]);
        }

        $html = '<h1>X OAuth bisection</h1><p>For each link, report: consent screen / error screen.</p><ul>';
        foreach ($urls as $label => $url) {
            $html .= '<li><a href="'.htmlspecialchars($url).'" target="_blank">'.htmlspecialchars($label).'</a></li>';
        }
        $html .= '</ul><p>client_id: '.htmlspecialchars($clientId).'</p>';

        return response($html)->header('Content-Type', 'text/html');
    }

    /**
     * Newsletter magic link: the recipient clicks from their own inbox, and
     * the signature (only we can mint it) + inbox possession prove the email.
     * Verifies on the spot, no OTP.
     */
    public function emailLogin(string $slug)
    {
        if (! request()->hasValidSignature()) {
            abort(401);
        }

        $email = strtolower((string) request()->query('email'));

        if (! $email) {
            abort(401);
        }

        session([self::VERIFIED_EMAIL_KEY => $email]);

        $poll = Poll::query()->where('slug', $slug)->where('status', 1)->first();

        session()->flash('success', $this->copyFor($poll, 'email_verified'));

        return redirect()->route('shop.poll.view', $slug);
    }

    /**
     * Handle the OAuth callback and verify the returned email.
     */
    public function oauthCallback(string $provider)
    {
        $slug = session()->pull('poll_oauth_poll');

        $poll = $slug ? Poll::query()->where('slug', $slug)->where('status', 1)->first() : null;

        try {
            $providerUser = Socialite::driver($provider)
                ->redirectUrl(route('shop.poll.oauth_callback', ['provider' => $provider]))
                ->user();
        } catch (\Throwable $e) {
            report($e);

            session()->flash('error', $this->copyFor($poll, 'oauth_failed'));

            return $slug ? redirect()->route('shop.poll.view', $slug) : redirect('/');
        }

        if (! $email = $providerUser->getEmail()) {
            session()->flash('error', $this->copyFor($poll, 'oauth_no_email'));

            return $slug ? redirect()->route('shop.poll.view', $slug) : redirect('/');
        }

        session([self::VERIFIED_EMAIL_KEY => strtolower($email)]);

        session()->flash('success', $this->copyFor($poll, 'email_verified'));

        return $slug ? redirect()->route('shop.poll.view', $slug) : redirect('/');
    }

    /**
     * True when the email was already subscribed before this poll existed —
     * only those voters count double.
     */
    private function subscribedBefore(string $email, Poll $poll): bool
    {
        $subscriber = $this->subscribersListRepository->findOneWhere([
            'email' => $email,
            'is_subscribed' => 1,
        ]);

        return $subscriber && ! $subscriber->created_at->greaterThan($poll->created_at);
    }

    /**
     * Poll copy with translation fallback when no poll is in scope.
     */
    private function copyFor(?Poll $poll, string $field): string
    {
        return $poll?->copy($field)
            ?? trans('poll::app.shop.poll.'.(Poll::COPY_KEY_MAP[$field] ?? str_replace('_', '-', $field)));
    }

    /**
     * Add the email to the newsletter list if not already subscribed.
     */
    private function subscribeIfNeeded(string $email): void
    {
        if ($this->subscribersListRepository->findOneWhere(['email' => $email, 'is_subscribed' => 1])) {
            return;
        }

        $subscriber = $this->subscribersListRepository->findOneByField('email', $email);

        if ($subscriber) {
            $this->subscribersListRepository->update([
                'is_subscribed' => 1,
                'token' => uniqid(),
            ], $subscriber->id);
        } else {
            $this->subscribersListRepository->create([
                'email' => $email,
                'is_subscribed' => 1,
                'token' => uniqid(),
                'customer_id' => auth()->guard('customer')->id(),
                'channel_id' => core()->getCurrentChannel()->id,
            ]);
        }

        if ($customer = auth()->guard('customer')->user()) {
            $customer->update(['subscribed_to_news_letter' => 1]);
        }
    }

    /**
     * Find an active poll or fail.
     */
    private function findPoll(string $slug, bool $allowEnded = false): Poll
    {
        return Poll::query()
            ->where('slug', $slug)
            ->where('status', 1)
            ->when(! $allowEnded, fn ($query) => $query->where(fn ($query) => $query
                ->whereNull('ends_at')
                ->orWhere('ends_at', '>', now())))
            ->firstOrFail();
    }

    /**
     * OAuth providers enabled in the admin configuration.
     */
    private function enabledOauthProviders(): array
    {
        return collect(['google', 'discord', 'twitter'])
            ->filter(fn ($provider) => core()->getConfigData("customer.settings.social_login.enable_{$provider}"))
            ->filter(fn ($provider) => core()->getConfigData("customer.settings.social_login.{$provider}_client_id"))
            ->values()
            ->all();
    }
}
