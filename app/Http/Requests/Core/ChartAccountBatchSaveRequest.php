<?php

namespace App\Http\Requests\Core;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ChartAccountBatchSaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $idRule = ['required', 'string', 'regex:/^(?:[0-9]+|new_[A-Za-z0-9_-]+)$/'];
        $clientIdRule = ['required', 'string', 'regex:/^new_[A-Za-z0-9_-]+$/'];

        return [
            'creates' => ['present', 'array'],
            'creates.*.id' => [...$clientIdRule, 'distinct'],
            'creates.*.parent_id' => $idRule,
            'creates.*.name' => ['required', 'string', 'max:30'],
            'creates.*.description' => ['nullable', 'string'],

            'updates' => ['present', 'array'],
            'updates.*.id' => $idRule,
            'updates.*.name' => ['required', 'string', 'max:30'],
            'updates.*.description' => ['nullable', 'string'],

            'moves' => ['present', 'array'],
            'moves.*.ids' => ['required', 'array', 'min:1'],
            'moves.*.ids.*' => [...$idRule, 'distinct'],
            'moves.*.parent_id' => $idRule,

            'archives' => ['present', 'array'],
            'archives.*.id' => $idRule,
        ];
    }
}
