<?php

namespace Inoventis\QueryProfiler\Services;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\DB;

class QueryProfilerManager
{
    public function __construct(
        private readonly QueryAggregator $aggregator,
        private readonly Filesystem $files,
        private readonly array $storageConfig = []
    ) {
    }

    public function append(array $entry): void
    {
        if ($this->isDatabaseStorage()) {
            $this->appendToDatabase($entry);
            return;
        }

        $path = $this->storagePath();
        $directory = dirname($path);

        if (! $this->files->exists($directory)) {
            $this->files->makeDirectory($directory, 0755, true);
        }

        $line = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        $this->files->append($path, $line);
    }

    public function recent(int $limit = 50): array
    {
        if ($this->isDatabaseStorage()) {
            return $this->recentFromDatabase($limit);
        }

        $path = $this->storagePath();
        if (! $this->files->exists($path)) {
            return [];
        }

        $lines = array_filter(explode(PHP_EOL, (string) $this->files->get($path)));
        $lines = array_slice(array_reverse($lines), 0, $limit);

        return array_values(array_filter(array_map(static function (string $line): ?array {
            $decoded = json_decode($line, true);
            return is_array($decoded) ? $decoded : null;
        }, $lines)));
    }

    public function find(string $id): ?array
    {
        if ($this->isDatabaseStorage()) {
            return $this->findFromDatabase($id);
        }

        foreach ($this->recent(500) as $entry) {
            if (($entry['id'] ?? null) === $id) {
                return $entry;
            }
        }

        return null;
    }

    public function report(?string $id = null, int $limit = 50): array
    {
        if ($id !== null) {
            $entry = $this->find($id);
            return [
                'entry' => $entry,
                'summary' => $this->aggregator->summarize($entry ? [$entry] : []),
            ];
        }

        $entries = $this->recent($limit);

        return [
            'entries' => $entries,
            'summary' => $this->aggregator->summarize($entries),
        ];
    }

    public function compare(string $beforeId, string $afterId): array
    {
        $before = $this->find($beforeId);
        $after = $this->find($afterId);

        return [
            'before' => $before,
            'after' => $after,
            'delta' => [
                'query_count' => ($after['query_count'] ?? 0) - ($before['query_count'] ?? 0),
                'duration_ms' => round((float) ($after['duration_ms'] ?? 0) - (float) ($before['duration_ms'] ?? 0), 2),
                'n_plus_one_score' => ($after['n_plus_one_score'] ?? 0) - ($before['n_plus_one_score'] ?? 0),
            ],
        ];
    }

    private function isDatabaseStorage(): bool
    {
        return ($this->storageConfig['driver'] ?? 'jsonl') === 'database';
    }

    private function appendToDatabase(array $entry): void
    {
        $payload = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        DB::connection($this->databaseConnection())
            ->table($this->databaseTable())
            ->insert([
                'entry_id' => $entry['id'] ?? null,
                'request_path' => $entry['request']['path'] ?? null,
                'request_method' => $entry['request']['method'] ?? null,
                'query_count' => $entry['query_count'] ?? 0,
                'duration_ms' => $entry['duration_ms'] ?? 0,
                'n_plus_one_score' => $entry['n_plus_one_score'] ?? 0,
                'payload' => $payload,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    }

    private function recentFromDatabase(int $limit): array
    {
        $rows = DB::connection($this->databaseConnection())
            ->table($this->databaseTable())
            ->orderByDesc('id')
            ->limit($limit)
            ->get(['payload']);

        return array_values(array_filter($rows->map(function ($row): ?array {
            $decoded = json_decode((string) $row->payload, true);
            return is_array($decoded) ? $decoded : null;
        })->all()));
    }

    private function findFromDatabase(string $id): ?array
    {
        $row = DB::connection($this->databaseConnection())
            ->table($this->databaseTable())
            ->where('entry_id', $id)
            ->first(['payload']);

        if (! $row) {
            return null;
        }

        $decoded = json_decode((string) $row->payload, true);
        return is_array($decoded) ? $decoded : null;
    }

    private function storagePath(): string
    {
        $relative = $this->storageConfig['path'] ?? 'app/query-profiler/logs.jsonl';

        if (str_starts_with($relative, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:\\\\/', $relative) === 1) {
            return $relative;
        }

        return storage_path($relative);
    }

    private function databaseConnection(): ?string
    {
        $connection = $this->storageConfig['connection'] ?? null;
        return $connection !== '' ? $connection : null;
    }

    private function databaseTable(): string
    {
        return (string) ($this->storageConfig['table'] ?? 'query_profiler_logs');
    }
}
