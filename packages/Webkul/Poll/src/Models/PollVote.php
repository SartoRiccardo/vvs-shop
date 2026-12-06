<?php

namespace Webkul\Poll\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Webkul\Poll\Contracts\PollVote as PollVoteContract;

class PollVote extends Model implements PollVoteContract
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'poll_id',
        'poll_option_id',
        'email',
        'customer_id',
        'channel_id',
        'weight',
    ];

    /**
     * Get the poll that owns the vote.
     */
    public function poll()
    {
        return $this->belongsTo(Poll::class);
    }

    /**
     * Get the option that was voted for.
     */
    public function option()
    {
        return $this->belongsTo(PollOption::class, 'poll_option_id');
    }
}
