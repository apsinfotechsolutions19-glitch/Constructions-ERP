<!doctype html>
<html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px}.table{width:100%;border-collapse:collapse}.table td,.table th{border:1px solid #ddd;padding:8px}</style></head><body>
<h1>Construction Projects Report</h1>
<table class="table">
    <thead><tr><th>Project</th><th>Customer</th><th>Status</th><th>Budget</th><th>Completion Cost</th></tr></thead>
    <tbody>
        @foreach ($projects as $project)
            <tr>
                <td>{{ $project->project_number }} - {{ $project->project_name }}</td>
                <td>{{ $project->customer?->company_name }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $project->status)) }}</td>
                <td>{{ number_format(optional($project->budget)->budget ?? 0, 2) }}</td>
                <td>{{ number_format(optional($project->completion)->final_cost ?? 0, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body></html>
