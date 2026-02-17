<?php

namespace Inoventis\QueryProfiler;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Inoventis\QueryProfiler\Middleware\QueryProfilerMiddleware;
use Inoventis\QueryProfiler\Services\QueryAggregator;
use Inoventis\QueryProfiler\Services\QueryProfilerManager;

class QueryProfilerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/query-profiler.php', 'query-profiler');

        $this->app->singleton(QueryAggregator::class, fn () => new QueryAggregator());
        $this->app->singleton('query-profiler', function ($app) {
            return new QueryProfilerManager(
                $app->make(QueryAggregator::class),
                $app['files'],
                (array) config('query-profiler.storage', [])
            );
        });
        $this->app->alias('query-profiler', QueryProfilerManager::class);
    }

    public function boot(Router $router): void
    {
        $router->aliasMiddleware('query-profiler', QueryProfilerMiddleware::class);
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        $this->publishes([
            __DIR__ . '/../config/query-profiler.php' => config_path('query-profiler.php'),
        ], 'query-profiler-config');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/query-profiler'),
        ], 'query-profiler-views');

        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'query-profiler-migrations');

        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'query-profiler');

        if ($this->shouldLoadPanelRoutes()) {
            $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        }
    }

    private function shouldLoadPanelRoutes(): bool
    {
        if (! (bool) config('query-profiler.panel.enabled', true)) {
            return false;
        }

        if (! (bool) config('query-profiler.panel.only_local', true)) {
            return true;
        }

        return $this->app->environment('local', 'testing');
    }
}
