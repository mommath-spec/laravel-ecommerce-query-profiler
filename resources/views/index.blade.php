<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Query Profiler</title>
    <style>
        body { font-family: ui-sans-serif, system-ui, sans-serif; margin: 24px; color: #1f2937; }
        h1 { margin-bottom: 8px; }
        .meta { margin-bottom: 18px; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        .badge { padding: 2px 8px; border-radius: 999px; font-size: 12px; }
        .badge-ok { background: #dcfce7; color: #166534; }
        .badge-warn { background: #fef9c3; color: #854d0e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <h1>Laravel Ecommerce Query Profiler</h1>
    <p class="meta">
        Requests: {{ $summary['requests_count'] ?? 0 }} |
        Queries total: {{ $summary['queries_total'] ?? 0 }} |
        N+1 hits: {{ $summary['n_plus_one_hits'] ?? 0 }} |
        Duration total: {{ $summary['duration_total_ms'] ?? 0 }} ms
    </p>

    <table>
        <thead>
            <tr>
                <th>When</th>
                <th>Request</th>
                <th>Queries</th>
                <th>N+1 score</th>
                <th>Duration</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($entries as $entry)
                <tr>
                    <td>{{ $entry['created_at'] ?? '-' }}</td>
                    <td>{{ ($entry['request']['method'] ?? 'GET') . ' ' . ($entry['request']['path'] ?? '-') }}</td>
                    <td>{{ $entry['query_count'] ?? 0 }}</td>
                    <td>
                        @php $score = (int) ($entry['n_plus_one_score'] ?? 0); @endphp
                        @if($score === 0)
                            <span class="badge badge-ok">0</span>
                        @elseif($score < 3)
                            <span class="badge badge-warn">{{ $score }}</span>
                        @else
                            <span class="badge badge-danger">{{ $score }}</span>
                        @endif
                    </td>
                    <td>{{ $entry['duration_ms'] ?? 0 }} ms</td>
                    <td><a href="{{ route('query-profiler.show', $entry['id']) }}">Details</a></td>
                </tr>
            @empty
                <tr><td colspan="6">No profiled requests yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
