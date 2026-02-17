<?php

namespace Inoventis\QueryProfiler\Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Inoventis\QueryProfiler\Services\QueryProfilerManager;
use Inoventis\QueryProfiler\Tests\TestCase;

class DatabaseStorageDriverTest extends TestCase
{
    public function test_it_stores_and_reads_entries_from_database_driver(): void
    {
        $this->app['config']->set('query-profiler.storage.driver', 'database');
        $this->app['config']->set('query-profiler.storage.table', 'query_profiler_logs');

        if (! Schema::hasTable('query_profiler_logs')) {
            Schema::create('query_profiler_logs', function (Blueprint $table): void {
                $table->id();
                $table->uuid('entry_id')->unique();
                $table->string('request_path')->nullable();
                $table->string('request_method', 10)->nullable();
                $table->unsignedInteger('query_count')->default(0);
                $table->decimal('duration_ms', 10, 2)->default(0);
                $table->unsignedInteger('n_plus_one_score')->default(0);
                $table->longText('payload');
                $table->timestamps();
            });
        }

        /** @var QueryProfilerManager $manager */
        $manager = $this->app->make(QueryProfilerManager::class);

        $manager->append([
            'id' => 'aaaaaaaa-aaaa-aaaa-aaaa-aaaaaaaaaaaa',
            'created_at' => now()->toIso8601String(),
            'request' => [
                'method' => 'GET',
                'path' => 'products/list',
                'full_url' => 'http://localhost/products/list',
                'route_name' => null,
            ],
            'duration_ms' => 12.5,
            'query_count' => 8,
            'n_plus_one_score' => 1,
            'table_breakdown' => ['products' => 8],
            'n_plus_one' => [['table' => 'products', 'count' => 8, 'severity' => 'medium']],
            'queries' => [],
        ]);

        $entries = $manager->recent(10);
        $this->assertCount(1, $entries);
        $this->assertSame('products/list', $entries[0]['request']['path']);

        $found = $manager->find('aaaaaaaa-aaaa-aaaa-aaaa-aaaaaaaaaaaa');
        $this->assertNotNull($found);
        $this->assertSame(8, $found['query_count']);
    }
}
