<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkflowActionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'stage' => ['required', 'string', 'max:80'],
            'action' => ['required', 'in:approved,rejected,revision'],
            'remarks' => ['nullable', 'string'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (in_array($this->input('action'), ['rejected', 'revision'], true) && blank($this->input('remarks'))) {
                $validator->errors()->add('remarks', 'Approval remarks are required when rejecting or requesting revision.');
            }
        });
    }
}
