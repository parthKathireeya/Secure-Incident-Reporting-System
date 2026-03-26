<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Incidents Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f4f6f9; }
        h2 { text-align: center; color: #333; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2>Incidents Report</h2>
    <p class="text-center">Generated on: {{ now()->format('Y-m-d H:i:s') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Reporter</th>
                <th>Assigned To</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incidents as $inc)
                <tr>
                    <td>#{{ $inc->id }}</td>
                    <td>{{ str($inc->title)->limit(40) }}</td>
                    <td>{{ $inc->category->value }}</td>
                    <td>{{ $inc->priority->value }}</td>
                    <td>{{ $inc->status->label() }}</td>
                    <td>{{ $inc->reporter->name }}</td>
                    <td>{{ $inc->assignee?->name ?? 'Unassigned' }}</td>
                    <td>{{ $inc->incident_date->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
