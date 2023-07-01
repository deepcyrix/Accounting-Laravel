<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class AllocationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:draft,submitted'],
            'purpose' => ['required', 'string'],
            'requestor' => ['required',' string'],
            'project' => ['required', 'string'],
            'total_amt_breakdown_inp' => ['required', 'regex:/^\d+(\.\d{1,2})?$/'],
            'request_date' => ['required', 'date'],
            'payee' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'frequency' => ['required', 'string', 'in:onetime,daily,weekly,monthly,quarterly,yearly'],
            'approx_date' => ['required_if:frequency,onetime', 'date'],
            'range_date' => ['required_if:frequency,!=onetime', 'string'],
            'pr_item_group.*.budget_item' => ['required', 'string'],
            'pr_item_group.*.budget_amt' => ['required', 'regex:/^\d+(\.\d{1,2})?$/'],
        ];
    }
}
