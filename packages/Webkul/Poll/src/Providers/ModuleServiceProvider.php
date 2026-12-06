<?php

namespace Webkul\Poll\Providers;

use Webkul\Core\Providers\CoreModuleServiceProvider;
use Webkul\Poll\Models\Poll;
use Webkul\Poll\Models\PollOption;
use Webkul\Poll\Models\PollVote;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        Poll::class,
        PollOption::class,
        PollVote::class,
    ];
}
