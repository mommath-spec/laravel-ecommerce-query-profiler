<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Query Profiler Compare</title>
    <style>
        body { font-family: ui-sans-serif, system-ui, sans-serif; margin: 24px; color: #1f2937; }
        h1 { margin-bottom: 8px; }
        .muted { color: #4b5563; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-top: 16px; }
        .card { border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        .good { color: #166534; }
        .bad { color: #991b1b; }
        @media (max-width: 900px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <h1>Before / After comparison</h1>
    <p class="muted">Use this view during optimization audits to verify if a refactor reduced query pressure.</p>

    <div class="grid">
        <div class="card">
            <h2>Before</h2>
            <p>{{ ($before['request']['method'] ?? 'GET') . ' ' . ($before['request']['path'] ?? '-') }}</p>
            <ul>
                <li>Queries: {{ $before['query_count'] ?? 0 }}</li>
                <li>Duration: {{ $before['duration_ms'] ?? 0 }} ms</li>
                <li>N+1 score: {{ $before['n_plus_one_score'] ?? 0 }}</li>
            </ul>
        </div>

        <div class="card">
            <h2>After</h2>
            <p>{{ ($after['request']['method'] ?? 'GET') . ' ' . ($after['request']['path'] ?? '-') }}</p>
            <ul>
                <li>Queries: {{ $after['query_count'] ?? 0 }}</li>
                <li>Duration: {{ $after['duration_ms'] ?? 0 }} ms</li>
                <li>N+1 score: {{ $after['n_plus_one_score'] ?? 0 }}</li>
            </ul>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Metric</th>
                <th>Delta</th>
                <th>Interpretation</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Query count</td>
                <td class="{{ ($delta['query_count'] ?? 0) <= 0 ? 'good' : 'bad' }}">{{ $delta['query_count'] ?? 0 }}</td>
                <td>{{ ($delta['query_count'] ?? 0) <= 0 ? 'Improved / stable' : 'Regressed' }}</td>
            </tr>
            <tr>
                <td>Duration (ms)</td>
                <td class="{{ ($delta['duration_ms'] ?? 0) <= 0 ? 'good' : 'bad' }}">{{ $delta['duration_ms'] ?? 0 }}</td>
                <td>{{ ($delta['duration_ms'] ?? 0) <= 0 ? 'Improved / stable' : 'Regressed' }}</td>
            </tr>
            <tr>
                <td>N+1 score</td>
                <td class="{{ ($delta['n_plus_one_score'] ?? 0) <= 0 ? 'good' : 'bad' }}">{{ $delta['n_plus_one_score'] ?? 0 }}</td>
                <td>{{ ($delta['n_plus_one_score'] ?? 0) <= 0 ? 'Improved / stable' : 'Regressed' }}</td>
            </tr>
        </tbody>
    </table>

    <p><a href="{{ route('query-profiler.index') }}">&larr; Back to list</a></p>
</body>
</html>
