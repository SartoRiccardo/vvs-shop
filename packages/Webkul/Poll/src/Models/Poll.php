<?php

namespace Webkul\Poll\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
        'slug',
        'status',
    ];

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): PollFactory
    {
        return PollFactory::new();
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
}
