<?php

namespace Inoventis\QueryProfiler\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inoventis\QueryProfiler\Services\QueryAggregator;
use Inoventis\QueryProfiler\Services\QueryProfilerManager;
use Symfony\Component\HttpFoundation\Response;

class QueryProfilerMiddleware
{
    private bool $shouldProfile = false;

    private float $startedAt = 0.0;

    private array $queries = [];

    private array $requestMeta = [];

    public function __construct(
        private readonly QueryProfilerManager $manager,
        private readonly QueryAggregator $aggregator
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! (bool) config('query-profiler.enabled', true)) {
            return $next($request);
        }

        $this->shouldProfile = $this->matchesRoute($request);

        if (! $this->shouldProfile) {
            return $next($request);
        }

        $this->startedAt = microtime(true);
        $this->queries = [];
        $this->requestMeta = [
            'id' => (string) Str::uuid(),
            'created_at' => now()->toIso8601String(),
            'method' => $request->method(),
            'path' => $request->path(),
            'full_url' => $request->fullUrl(),
            'route_name' => optional($request->route())->getName(),
        ];

        DB::listen(function ($query): void {
            $this->queries[] = [
                'sql' => (string) $query->sql,
                'time_ms' => (float) $query->time,
                'bindings_count' => is_array($query->bindings ?? null) ? count($query->bindings) : 0,
            ];
        });

        return $next($request);
    }

    public function terminate($request, $response): void
    {
        if (! $this->shouldProfile) {
            return;
        }

        $durationMs = (microtime(true) - $this->startedAt) * 1000;
        $threshold = (int) config('query-profiler.n_plus_one_threshold', 20);

        $entry = $this->aggregator->buildEntry($this->queries, $this->requestMeta, $durationMs, $threshold);
        $this->manager->append($entry);
    }

    private function matchesRoute(Request $request): bool
    {
        $path = $request->path();
        $includes = (array) config('query-profiler.route_patterns', []);
        $excludes = (array) config('query-profiler.exclude_patterns', []);

        foreach ($excludes as $pattern) {
            if (Str::is($pattern, $path)) {
                return false;
            }
        }

        if ($includes === []) {
            return true;
        }

        foreach ($includes as $pattern) {
            if (Str::is($pattern, $path)) {
                return true;
            }
        }

        return false;
    }
}
