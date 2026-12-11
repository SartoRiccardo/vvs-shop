<?php

namespace Webkul\FPC\CacheProfiles;

use Illuminate\Http\Request;
use Spatie\ResponseCache\CacheProfiles\CacheAllSuccessfulGetRequests;

/**
 * Full-page cache that skips the poll pages: they render a different branch
 * per session state (verify form / vote form / reveal), so a cached copy
 * would be served to the wrong visitor.
 */
class ExcludePolls extends CacheAllSuccessfulGetRequests
{
    /**
     * Do not cache poll requests.
     *
     * @return bool
     */
    public function shouldCacheRequest(Request $request): bool
    {
        if ($request->is('poll') || $request->is('poll/*')) {
            return false;
        }

        return parent::shouldCacheRequest($request);
    }
}
