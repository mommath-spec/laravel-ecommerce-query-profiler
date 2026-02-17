<?php

use Illuminate\Support\Facades\Route;
use Inoventis\QueryProfiler\Http\Controllers\QueryProfilerController;

$prefix = (string) config('query-profiler.panel.route_prefix', 'query-profiler');
$middleware = (array) config('query-profiler.panel.middleware', ['web']);
$ability = config('query-profiler.panel.ability');

Route::prefix($prefix)
    ->middleware($middleware)
    ->group(function () use ($ability): void {
        $index = Route::get('/', [QueryProfilerController::class, 'index'])
            ->name('query-profiler.index');

        if (! empty($ability)) {
            $index->can((string) $ability);
        }

        $compare = Route::get('/compare/requests', [QueryProfilerController::class, 'compare'])
            ->name('query-profiler.compare');

        if (! empty($ability)) {
            $compare->can((string) $ability);
        }

        $show = Route::get('/{id}', [QueryProfilerController::class, 'show'])
            ->name('query-profiler.show')
            ->where('id', '[A-Za-z0-9\-]+');

        if (! empty($ability)) {
            $show->can((string) $ability);
        }
    });
