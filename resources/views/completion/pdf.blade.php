<!doctype html>
<html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#111}h1,h2{margin:0 0 12px}.meta{margin:0 0 6px}.table{width:100%;border-collapse:collapse;margin-top:16px}.table td,.table th{border:1px solid #ddd;padding:8px}</style></head><body>
<h1>Completion Report</h1>
<p class="meta"><strong>Project:</strong> {{ $project->project_name }} ({{ $project->project_number }})</p>
<p class="meta"><strong>Customer:</strong> {{ $project->customer?->company_name }}</p>
<p class="meta"><strong>Final Cost:</strong> {{ number_format(optional($project->completion)->final_cost ?? 0, 2) }}</p>
<p class="meta"><strong>Budget Used:</strong> {{ number_format(optional($project->completion)->budget_used ?? 0, 2) }}</p>
<p class="meta"><strong>Cost Variance:</strong> {{ number_format(optional($project->completion)->cost_variance ?? 0, 2) }}</p>
<h2>Summary</h2>
<p>{{ optional($project->completion)->project_summary }}</p>
<h2>Vendor Summary</h2>
<p>{{ optional($project->completion)->vendor_summary }}</p>
</body></html>
