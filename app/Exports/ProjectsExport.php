<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProjectsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Project::with('customer')->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Project Number',
            'Project Name',
            'Customer',
            'Location',
            'Estimated Cost',
            'Status',
            'Current Stage',
            'Start Date',
            'Expected End Date',
        ];
    }

    public function map($project): array
    {
        return [
            $project->project_number,
            $project->project_name,
            $project->customer?->company_name,
            $project->location,
            $project->estimated_cost,
            $project->status,
            $project->current_stage,
            optional($project->start_date)?->format('Y-m-d'),
            optional($project->expected_end_date)?->format('Y-m-d'),
        ];
    }
}
