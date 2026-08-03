<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_number' => ['required', 'string', 'max:50', 'unique:projects,project_number,' . $this->route('project')->id],
            'project_name' => ['required', 'string', 'max:255'],
            'customer_id' => ['required', 'exists:customers,id'],
            'site_engineer_id' => ['nullable', 'exists:users,id'],
            'site_manager_id' => ['nullable', 'exists:users,id'],
            'site_address' => ['required', 'string', 'max:500'],
            'location' => ['nullable', 'string', 'max:255'],
            'estimated_cost' => ['required', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'expected_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string', 'max:80'],
            'current_stage' => ['required', 'string', 'max:80'],
        ];
    }
}
