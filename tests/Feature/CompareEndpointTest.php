<?php

namespace Inoventis\QueryProfiler\Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Inoventis\QueryProfiler\Services\QueryProfilerManager;
use Inoventis\QueryProfiler\Tests\TestCase;

class CompareEndpointTest extends TestCase
{
    public function test_it_renders_compare_endpoint_for_two_profiled_requests(): void
    {
        Route::middleware('query-profiler')->get('/products/compare-source', function () {
            DB::table('products')->where('id', 1)->first();
            DB::table('products')->where('id', 2)->first();

            return response('ok');
        });

        Route::middleware('query-profiler')->get('/products/compare-target', function () {
            for ($i = 1; $i <= 6; $i++) {
                DB::table('products')->where('id', $i <= 5 ? $i : 1)->first();
            }

            return response('ok');
        });

        $this->get('/products/compare-source')->assertOk();
        $this->get('/products/compare-target')->assertOk();

        /** @var QueryProfilerManager $manager */
        $manager = $this->app->make(QueryProfilerManager::class);
        $entries = $manager->recent(10);

        $beforeId = $entries[1]['id'];
        $afterId = $entries[0]['id'];

        $this->get('/query-profiler/compare/requests?before=' . $beforeId . '&after=' . $afterId)
            ->assertOk()
            ->assertSee('Before / After comparison');
    }
}
