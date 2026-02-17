<?php

namespace Inoventis\QueryProfiler\Services;

class QueryAggregator
{
    public function buildEntry(array $queries, array $requestMeta, float $durationMs, int $threshold): array
    {
        $normalized = array_map(function (array $query): array {
            $table = $this->extractTable((string) ($query['sql'] ?? ''));

            return [
                'sql' => (string) ($query['sql'] ?? ''),
                'time_ms' => (float) ($query['time_ms'] ?? 0),
                'bindings_count' => (int) ($query['bindings_count'] ?? 0),
                'table' => $table,
            ];
        }, $queries);

        $tableCounts = [];
        foreach ($normalized as $item) {
            $table = $item['table'] ?: 'unknown';
            $tableCounts[$table] = ($tableCounts[$table] ?? 0) + 1;
        }

        $nPlusOne = [];
        foreach ($tableCounts as $table => $count) {
            if ($table !== 'unknown' && $count >= $threshold) {
                $nPlusOne[] = [
                    'table' => $table,
                    'count' => $count,
                    'severity' => $count >= ($threshold * 2) ? 'high' : 'medium',
                ];
            }
        }

        usort($nPlusOne, fn (array $a, array $b) => $b['count'] <=> $a['count']);

        return [
            'id' => $requestMeta['id'],
            'created_at' => $requestMeta['created_at'],
            'request' => [
                'method' => $requestMeta['method'],
                'path' => $requestMeta['path'],
                'full_url' => $requestMeta['full_url'],
                'route_name' => $requestMeta['route_name'],
            ],
            'duration_ms' => round($durationMs, 2),
            'query_count' => count($normalized),
            'n_plus_one_score' => count($nPlusOne),
            'table_breakdown' => $tableCounts,
            'n_plus_one' => $nPlusOne,
            'queries' => $normalized,
        ];
    }

    public function summarize(array $entries): array
    {
        $totalQueries = 0;
        $totalDuration = 0;
        $nPlusOneHits = 0;

        foreach ($entries as $entry) {
            $totalQueries += (int) ($entry['query_count'] ?? 0);
            $totalDuration += (float) ($entry['duration_ms'] ?? 0);
            $nPlusOneHits += count((array) ($entry['n_plus_one'] ?? []));
        }

        return [
            'requests_count' => count($entries),
            'queries_total' => $totalQueries,
            'duration_total_ms' => round($totalDuration, 2),
            'n_plus_one_hits' => $nPlusOneHits,
        ];
    }

    public function extractTable(string $sql): ?string
    {
        $normalized = strtolower(trim($sql));

        $patterns = [
            '/from\s+[`\"]?([a-z0-9_\.]+)[`\"]?/i',
            '/update\s+[`\"]?([a-z0-9_\.]+)[`\"]?/i',
            '/into\s+[`\"]?([a-z0-9_\.]+)[`\"]?/i',
            '/join\s+[`\"]?([a-z0-9_\.]+)[`\"]?/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $normalized, $matches) === 1) {
                return $matches[1];
            }
        }

        return null;
    }
}
