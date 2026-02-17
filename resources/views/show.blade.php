<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Query Profiler Details</title>
    <style>
        body { font-family: ui-sans-serif, system-ui, sans-serif; margin: 24px; color: #1f2937; }
        h1 { margin-bottom: 8px; }
        .meta { margin-bottom: 18px; color: #4b5563; }
        .alert { border: 1px solid #fecaca; background: #fef2f2; color: #7f1d1d; padding: 10px 12px; border-radius: 8px; margin-bottom: 16px; }
        .ok { border-color: #bbf7d0; background: #f0fdf4; color: #166534; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 10px; border-bottom: 1px solid #e5e7eb; text-align: left; vertical-align: top; }
        code { white-space: pre-wrap; word-break: break-word; }
    </style>
</head>
<body>
    <h1>Request details</h1>
    <p class="meta">
        {{ ($entry['request']['method'] ?? 'GET') . ' ' . ($entry['request']['full_url'] ?? '-') }}
        | {{ $entry['query_count'] ?? 0 }} queries
        | {{ $entry['duration_ms'] ?? 0 }} ms
    </p>

    @if(!empty($entry['n_plus_one']))
        <div class="alert">
            Potential N+1 detected:
            @foreach($entry['n_plus_one'] as $hit)
                <strong>{{ $hit['table'] }}</strong> ({{ $hit['count'] }} queries, {{ $hit['severity'] }})
            @endforeach
        </div>
    @else
        <div class="alert ok">No N+1 patterns detected for this request.</div>
    @endif

    <p><a href="{{ route('query-profiler.index') }}">&larr; Back to list</a></p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Table</th>
                <th>Time (ms)</th>
                <th>Bindings</th>
                <th>SQL</th>
            </tr>
        </thead>
        <tbody>
            @foreach(($entry['queries'] ?? []) as $index => $query)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $query['table'] ?? 'unknown' }}</td>
                    <td>{{ $query['time_ms'] ?? 0 }}</td>
                    <td>{{ $query['bindings_count'] ?? 0 }}</td>
                    <td><code>{{ $query['sql'] ?? '' }}</code></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
