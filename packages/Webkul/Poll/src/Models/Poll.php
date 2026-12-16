<?php

namespace Webkul\Poll\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Webkul\Poll\Contracts\Poll as PollContract;
use Webkul\Poll\Database\Factories\PollFactory;

class Poll extends Model implements PollContract
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'question',
        'description',
        'image',
        'slug',
        'status',
        'ends_at',
        'hide_from_seo',
        'browse_url',
        'browse_label',
        'countdown_label',
        'poll_ended',

        'newsletter_question',
        'newsletter_yes',
        'newsletter_yes_note',
        'newsletter_no',
        'newsletter_plug_title',
        'newsletter_plug_subtitle',
        'newsletter_subscribed_note',
        'submit_label',
        'vote_registered',
        'already_voted',
        'verify_first',
        'option_invalid',
        'verify_intro',
        'divider_label',
        'email_label',
        'send_code_label',
        'code_sent_to',
        'code_sent',
        'code_already_sent',
        'code_invalid',
        'email_verified',
        'code_label',
        'verify_code_label',
        'resend_code',
        'oauth_failed',
        'oauth_no_email',
        'email_subject',
        'email_intro',
        'email_expires',
    ];

    /**
     * Per-poll copy columns (null falls back to package translations).
     */
    public const COPY_COLUMNS = [
        'newsletter_question',
        'newsletter_yes',
        'newsletter_yes_note',
        'newsletter_no',
        'newsletter_plug_title',
        'newsletter_plug_subtitle',
        'newsletter_subscribed_note',
        'submit_label',
        'vote_registered',
        'already_voted',
        'verify_first',
        'option_invalid',
        'verify_intro',
        'divider_label',
        'email_label',
        'send_code_label',
        'code_sent_to',
        'code_sent',
        'code_already_sent',
        'code_invalid',
        'email_verified',
        'code_label',
        'verify_code_label',
        'resend_code',
        'oauth_failed',
        'oauth_no_email',
        'email_subject',
        'email_intro',
        'email_expires',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'ends_at' => 'datetime',
    ];

    /**
     * Copy columns whose translation key differs from the snake_case name.
     */
    public const COPY_KEY_MAP = [
        'submit_label' => 'submit-vote',
        'newsletter_subscribed_note' => 'newsletter-subscribed',
        'code_label' => 'verification-code',
        'verify_code_label' => 'verify-code',
        'send_code_label' => 'send-code',
        'divider_label' => 'or',
        'poll_ended' => 'poll-ended',
        'email_subject' => 'verification-email.subject',
        'email_intro' => 'verification-email.intro',
        'email_expires' => 'verification-email.expires',
    ];

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): PollFactory
    {
        return PollFactory::new();
    }

    /**
     * Whether the poll's end date has passed.
     */
    public function getEndedAttribute(): bool
    {
        return $this->ends_at && $this->ends_at->isPast();
    }

    /**
     * Full URL of the poll image.
     */
    public function getImageUrlAttribute(): string
    {
        return $this->image ? Storage::url($this->image) : '';
    }

    /**
     * Get the options for the poll.
     */
    public function options()
    {
        return $this->hasMany(PollOption::class)->orderBy('sort_order');
    }

    /**
     * Get the votes for the poll.
     */
    public function votes()
    {
        return $this->hasMany(PollVote::class);
    }

    /**
     * Resolve a copy field: the poll's own value, or the package
     * translation as default. Columns are snake_case, translation
     * keys kebab-case.
     */
    public function copy(string $field): string
    {
        // Empty strings count as "not set" — the admin form posts all copy
        // fields, so cleared textareas blank the column instead of nulling it.
        $value = $this->{$field};

        return ($value === null || $value === '')
            ? trans('poll::app.shop.poll.'.(self::COPY_KEY_MAP[$field] ?? str_replace('_', '-', $field)))
            : $value;
    }
}
