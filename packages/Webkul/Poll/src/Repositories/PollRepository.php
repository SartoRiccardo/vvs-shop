<?php

namespace Webkul\Poll\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Poll\Contracts\Poll as PollContract;

class PollRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return PollContract::class;
    }
}
