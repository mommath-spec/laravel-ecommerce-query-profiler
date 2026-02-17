<?php

namespace Inoventis\QueryProfiler\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inoventis\QueryProfiler\Services\QueryProfilerManager;

class QueryProfilerController extends Controller
{
    public function __construct(private readonly QueryProfilerManager $manager)
    {
    }

    public function index(Request $request): View
    {
        $limit = max(1, min(100, (int) $request->query('limit', 30)));
        $payload = $this->manager->report(null, $limit);

        return view('query-profiler::index', [
            'entries' => $payload['entries'] ?? [],
            'summary' => $payload['summary'] ?? [],
        ]);
    }

    public function show(string $id): View
    {
        $payload = $this->manager->report($id);

        abort_if(empty($payload['entry']), 404);

        return view('query-profiler::show', [
            'entry' => $payload['entry'],
            'summary' => $payload['summary'] ?? [],
        ]);
    }

    public function compare(Request $request): View
    {
        $beforeId = (string) $request->query('before', '');
        $afterId = (string) $request->query('after', '');

        abort_if($beforeId === '' || $afterId === '', 422, 'Missing before/after request IDs.');

        $payload = $this->manager->compare($beforeId, $afterId);
        abort_if(empty($payload['before']) || empty($payload['after']), 404);

        return view('query-profiler::compare', $payload);
    }
}
