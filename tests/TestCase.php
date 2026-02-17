<?php

namespace Inoventis\QueryProfiler\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Inoventis\QueryProfiler\QueryProfilerServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        $app['config']->set('query-profiler.enabled', true);
        $app['config']->set('query-profiler.route_patterns', ['products*', 'orders*']);
        $app['config']->set('query-profiler.n_plus_one_threshold', 5);
        $app['config']->set('query-profiler.storage.path', 'framework/testing/query-profiler-test.jsonl');
        $app['config']->set('query-profiler.panel.only_local', false);
    }

    protected function getPackageProviders($app): array
    {
        return [
            QueryProfilerServiceProvider::class,
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        for ($i = 1; $i <= 5; $i++) {
            $this->app['db']->table('products')->insert([
                'name' => 'Product ' . $i,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->app['files']->delete(storage_path('framework/testing/query-profiler-test.jsonl'));
    }
}
