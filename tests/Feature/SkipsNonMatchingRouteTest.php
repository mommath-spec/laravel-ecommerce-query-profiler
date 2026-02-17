<?php

namespace Inoventis\QueryProfiler\Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Inoventis\QueryProfiler\Services\QueryProfilerManager;
use Inoventis\QueryProfiler\Tests\TestCase;

class SkipsNonMatchingRouteTest extends TestCase
{
    public function test_it_skips_non_matching_route_patterns(): void
    {
        Route::middleware('query-profiler')->get('/health', function () {
            DB::table('products')->count();

            return response('ok');
        });

        $this->get('/health')->assertOk();

        /** @var QueryProfilerManager $manager */
        $manager = $this->app->make(QueryProfilerManager::class);
        $this->assertCount(0, $manager->recent(10));
    }
}
