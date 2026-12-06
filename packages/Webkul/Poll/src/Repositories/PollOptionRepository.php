<?php

namespace Webkul\Poll\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Poll\Contracts\PollOption as PollOptionContract;

class PollOptionRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return PollOptionContract::class;
    }
}
