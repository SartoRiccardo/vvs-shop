<?php

namespace Webkul\Poll\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Poll\Contracts\PollOption as PollOptionContract;
use Webkul\Poll\Database\Factories\PollOptionFactory;

class PollOption extends Model implements PollOptionContract
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'poll_id',
        'label',
        'image',
        'result_html',
        'image_happy',
        'image_sad',
        'image_win',
        'sort_order',
    ];

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): PollOptionFactory
    {
        return PollOptionFactory::new();
    }

    /**
     * Get the poll that owns the option.
     */
    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    /**
     * Get the votes for the option.
     */
    public function votes(): HasMany
    {
        return $this->hasMany(PollVote::class);
    }
}
