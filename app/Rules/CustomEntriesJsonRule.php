<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class CustomEntriesJsonRule implements InvokableRule, Rule
{
    public function __construct(
        private string $itemField,
        private string $amountField,
    ) {
    }

    public function __invoke($attribute, $value, $fail)
    {
        $blocks = json_decode($value, true);

        if (! is_array($blocks) || empty($blocks)) {
            $fail('At least one entry is required.');

            return;
        }

        $seenDates = [];

        foreach ($blocks as $block) {
            $date = $block['date'] ?? null;

            if (empty($date) || ! $this->isValidDate($date)) {
                $fail('Each entry needs a valid date.');

                return;
            }

            if (isset($seenDates[$date])) {
                $fail(sprintf(
                    'An entry for %s already exists — edit that entry instead of adding another.',
                    date('F j, Y', strtotime($date))
                ));

                return;
            }

            $seenDates[$date] = true;

            $items = $block['items'] ?? null;

            if (! is_array($items) || empty($items)) {
                $fail('Each entry needs at least one item.');

                return;
            }

            $messages = $this->messages();

            foreach ($items as $item) {
                $validator = Validator::make($item, [
                    $this->itemField => 'required|string|max:255',
                    $this->amountField => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
                ], $messages);

                if ($validator->fails()) {
                    $fail('Please fill out all the fields in the Items.');

                    return;
                }
            }
        }
    }

    private function isValidDate(string $date): bool
    {
        $parsed = \DateTime::createFromFormat('Y-m-d', $date);

        return $parsed && $parsed->format('Y-m-d') === $date;
    }

    private function messages(): array
    {
        if ($this->itemField === 'budget_item') {
            return [
                'budget_item.required' => 'The Expense item field is required.',
                'budget_item.max' => 'The Expense item field has reached maximum character.',
                'budget_amt.required' => 'The Expense amount field is required.',
                'budget_amt.regex' => 'Expected Amount field invalid format. (use XX.XX format)',
                'budget_amt.max' => 'Expected Amount field must not exceed hundred trillion digits.',
            ];
        }

        return [
            'inflow_item.required' => 'The Item field is required.',
            'inflow_item.max' => 'The Item field has reached maximum character.',
            'expected_amt.required' => 'Expected Amount field is required.',
            'expected_amt.regex' => 'Expected Amount field invalid format. (use XX.XX format)',
            'expected_amt.max' => 'Expected Amount field must not exceed hundred trillion digits.',
        ];
    }

    public function passes($attribute, $value)
    {
        $blocks = json_decode($value, true);

        if (! is_array($blocks) || empty($blocks)) {
            return false;
        }

        $seenDates = [];

        foreach ($blocks as $block) {
            $date = $block['date'] ?? null;

            if (empty($date) || ! $this->isValidDate($date) || isset($seenDates[$date])) {
                return false;
            }

            $seenDates[$date] = true;

            $items = $block['items'] ?? null;

            if (! is_array($items) || empty($items)) {
                return false;
            }

            foreach ($items as $item) {
                $validator = Validator::make($item, [
                    $this->itemField => 'required|string|max:255',
                    $this->amountField => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
                ]);

                if ($validator->fails()) {
                    return false;
                }
            }
        }

        return true;
    }

    public function message()
    {
        return 'Please fill out all the fields in the Items.';
    }
}
