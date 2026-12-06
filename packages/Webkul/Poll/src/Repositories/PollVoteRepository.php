<?php

namespace Webkul\Poll\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Poll\Contracts\PollVote as PollVoteContract;

class PollVoteRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return PollVoteContract::class;
    }
}
