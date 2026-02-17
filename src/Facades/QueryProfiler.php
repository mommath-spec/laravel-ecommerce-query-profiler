<?php

namespace Inoventis\QueryProfiler\Facades;

use Illuminate\Support\Facades\Facade;

class QueryProfiler extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'query-profiler';
    }
}
