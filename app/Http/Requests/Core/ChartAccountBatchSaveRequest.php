<?php

namespace App\Http\Requests\Core;

use App\Support\ChartAccountType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChartAccountBatchSaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $normalize = function (array $items, bool $includeAccountCode = false): array {
            return collect($items)->map(function ($item) use ($includeAccountCode) {
                if (! is_array($item)) {
                    return $item;
                }

                if ($includeAccountCode && array_key_exists('account_code', $item)) {
                    $code = trim((string) ($item['account_code'] ?? ''));
                    $item['account_code'] = $code === '' ? null : $code;
                }

                return $item;
            })->all();
        };

        $this->merge([
            'creates' => $normalize($this->input('creates', []), true),
            'updates' => $normalize($this->input('updates', []), true),
            'moves' => $this->input('moves', []),
            'archives' => $this->input('archives', []),
        ]);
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
            'creates.*.name' => ['required', 'string'],
            'creates.*.description' => ['nullable', 'string'],
            'creates.*.account_code' => ['nullable', 'string', 'max:50', 'regex:/^\d+$/'],
            'creates.*.account_type' => ['nullable', 'string', Rule::in(ChartAccountType::allOptions())],

            'updates' => ['present', 'array'],
            'updates.*.id' => $idRule,
            'updates.*.name' => ['required', 'string'],
            'updates.*.description' => ['nullable', 'string'],
            'updates.*.account_code' => ['nullable', 'string', 'max:50', 'regex:/^\d+$/'],
            'updates.*.account_type' => ['nullable', 'string', Rule::in(ChartAccountType::allOptions())],

            'moves' => ['present', 'array'],
            'moves.*.ids' => ['required', 'array', 'min:1'],
            'moves.*.ids.*' => [...$idRule, 'distinct'],
            'moves.*.parent_id' => $idRule,

            'archives' => ['present', 'array'],
            'archives.*.id' => $idRule,
        ];
    }

    public function messages(): array
    {
        return [
            'creates.*.name.required' => 'The account name is required.',
            'creates.*.name.string' => 'The account name must be a valid text.',
            'creates.*.description.string' => 'The description must be a valid text.',
            'creates.*.account_code.string' => 'The account code must be a valid text.',
            'creates.*.account_code.max' => 'The account code must not exceed 50 characters.',
            'creates.*.account_code.regex' => 'The account code must contain only numbers.',
            'updates.*.name.required' => 'The account name is required.',
            'updates.*.name.string' => 'The account name must be a valid text.',
            'updates.*.description.string' => 'The description must be a valid text.',
            'updates.*.account_code.string' => 'The account code must be a valid text.',
            'updates.*.account_code.max' => 'The account code must not exceed 50 characters.',
            'updates.*.account_code.regex' => 'The account code must contain only numbers.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $codes = collect($this->input('creates', []))
                ->merge($this->input('updates', []))
                ->pluck('account_code')
                ->filter(fn ($code) => is_string($code) && trim($code) !== '')
                ->map(fn ($code) => trim($code));

            $duplicates = $codes->duplicates()->unique()->values();
            if ($duplicates->isNotEmpty()) {
                $validator->errors()->add(
                    'account_code',
                    'Duplicate account codes in batch: '.$duplicates->implode(', ')
                );
            }
        });
    }
}
