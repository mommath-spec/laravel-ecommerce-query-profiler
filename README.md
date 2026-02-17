# Laravel Ecommerce Query Profiler

A lightweight Laravel package for ecommerce-focused DB profiling and quick N+1 spotting.

It captures queries per request, flags suspicious table-level repetition, and exposes a simple `/query-profiler` panel to inspect recent requests.

## Why this package

In ecommerce projects, heavy routes like product listing, order listing, dashboards, and reporting pages often suffer from:

- hidden N+1 query patterns,
- expensive repeated table lookups,
- performance regressions after feature changes.

This package gives teams a practical audit tool for development and optimization sprints.

## Features

- Middleware-based query capture (`DB::listen`) for selected routes.
- N+1 heuristic score (e.g. 20+ queries against same table in one request).
- JSONL or Database storage (`query_profiler_logs`) for request logs.
- Built-in panel:
  - list: `/query-profiler`
  - details: `/query-profiler/{request-id}`
  - compare: `/query-profiler/compare/requests?before={id}&after={id}`
- Programmatic API via manager/facade:
  - `app('query-profiler')->report()`
  - `app('query-profiler')->compare($beforeId, $afterId)`

## Installation

```bash
composer require inoventis/laravel-ecommerce-query-profiler
```

Auto-discovery is enabled. Optionally publish config:

```bash
php artisan vendor:publish --tag=query-profiler-config
```

To use database storage, publish migrations and migrate:

```bash
php artisan vendor:publish --tag=query-profiler-migrations
php artisan migrate
```

## Basic setup

1. Add middleware alias usage to routes you want to profile:

```php
Route::middleware(['web', 'query-profiler'])->group(function () {
    Route::get('/products', ProductController::class);
    Route::get('/orders', OrderController::class);
});
```

1. Configure route patterns in `config/query-profiler.php`:

```php
'route_patterns' => ['products*', 'orders*'],
```

1. Open panel:

- `GET /query-profiler`

> By default, panel routes are available only in `local`/`testing`.

## Configuration reference

- `enabled` - global on/off switch.
- `route_patterns` - wildcard list of profiled URL paths.
- `exclude_patterns` - wildcard list always skipped.
- `n_plus_one_threshold` - table repetition threshold.
- `storage.driver` - `jsonl` (default) or `database`.
- `storage.path` - relative path under `storage_path()` for JSONL logs.
- `storage.connection` - optional DB connection for database driver.
- `storage.table` - table name for database driver (`query_profiler_logs`).
- `panel.route_prefix` - panel URL prefix.
- `panel.middleware` - middleware stack for panel routes.
- `panel.ability` - optional ability for `->can()` authorization.
- `panel.only_local` - force panel to local/testing.

## How to interpret report

Each request entry includes:

- `query_count` - total SQL statements for request,
- `duration_ms` - total request duration measured in middleware,
- `table_breakdown` - how many statements hit each table,
- `n_plus_one` - suspicious table hits over threshold.

Use this as a fast signal. Then confirm root cause in code (`with()`, eager loading, chunking, indexes, caching).

## API usage

```php
$report = app('query-profiler')->report();
$latest = app('query-profiler')->report(id: 'request-uuid');
$compare = app('query-profiler')->compare('before-uuid', 'after-uuid');
```

## Before/after compare endpoint

Use this endpoint to compare optimization results:

- `GET /query-profiler/compare/requests?before={id}&after={id}`

It returns a visual delta for:

- query count,
- duration (ms),
- N+1 score.

Negative delta means improvement.

## Development

```bash
composer install
composer test
composer pint
composer phpstan
```

## Tests

Included tests cover:

- profiling matching routes and N+1 flagging,
- skipping non-matching routes,
- query table extraction and heuristic scoring.

## Ready GitHub issues (EN/PL)

Prepared issue backlog for publishing workflow:

- `docs/github-issues.en-pl.md`

## License

MIT
