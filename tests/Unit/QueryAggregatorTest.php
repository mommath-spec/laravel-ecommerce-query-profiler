<?php

namespace Inoventis\QueryProfiler\Tests\Unit;

use Inoventis\QueryProfiler\Services\QueryAggregator;
use PHPUnit\Framework\TestCase;

class QueryAggregatorTest extends TestCase
{
    public function test_extract_table_from_select_query(): void
    {
        $aggregator = new QueryAggregator();

        $table = $aggregator->extractTable('select * from `orders` where id = ?');

        $this->assertSame('orders', $table);
    }

    public function test_build_entry_flags_n_plus_one_when_threshold_reached(): void
    {
        $aggregator = new QueryAggregator();

        $queries = [];
        for ($i = 0; $i < 6; $i++) {
            $queries[] = [
                'sql' => 'select * from products where id = ?',
                'time_ms' => 1.2,
                'bindings_count' => 1,
            ];
        }

        $entry = $aggregator->buildEntry($queries, [
            'id' => 'req-1',
            'created_at' => gmdate('c'),
            'method' => 'GET',
            'path' => 'products/list',
            'full_url' => 'http://localhost/products/list',
            'route_name' => null,
        ], 15.7, 5);

        $this->assertSame(6, $entry['query_count']);
        $this->assertNotEmpty($entry['n_plus_one']);
        $this->assertSame('products', $entry['n_plus_one'][0]['table']);
    }
}
