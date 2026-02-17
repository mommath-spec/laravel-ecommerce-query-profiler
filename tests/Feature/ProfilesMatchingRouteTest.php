<?php

namespace Inoventis\QueryProfiler\Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Inoventis\QueryProfiler\Services\QueryProfilerManager;
use Inoventis\QueryProfiler\Tests\TestCase;

class ProfilesMatchingRouteTest extends TestCase
{
    public function test_it_profiles_matching_route_and_detects_n_plus_one(): void
    {
        Route::middleware('query-profiler')->get('/products/list', function () {
            for ($i = 1; $i <= 8; $i++) {
                DB::table('products')->where('id', $i <= 5 ? $i : 1)->first();
            }

            return response()->json(['ok' => true]);
        });

        $this->get('/products/list')->assertOk();

        /** @var QueryProfilerManager $manager */
        $manager = $this->app->make(QueryProfilerManager::class);
        $entries = $manager->recent(10);

        $this->assertCount(1, $entries);
        $this->assertSame('products/list', $entries[0]['request']['path']);
        $this->assertGreaterThanOrEqual(8, $entries[0]['query_count']);
        $this->assertNotEmpty($entries[0]['n_plus_one']);
        $this->assertSame('products', $entries[0]['n_plus_one'][0]['table']);
    }
}
