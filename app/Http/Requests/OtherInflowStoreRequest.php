<?php

namespace App\Http\Requests;

use App\Rules\OtherItemJsonRule;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Rules\CustomEntriesJsonRule;

class OtherInflowStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function prepareForValidation()
    {
        $brkLines = json_decode($this->input('brk_lines'), true);
        if (is_array($brkLines)) {
            foreach ($brkLines as &$line) {
                if (isset($line['expected_amt'])) {
                    $line['expected_amt'] = $this->parseMoney($line['expected_amt']);
                }
            }
            // Merge the sanitized JSON back
            $this->merge([
                'brk_lines' => json_encode($brkLines),
            ]);
        }

        // Custom frequency: strip commas from every block's item amounts
        // before CustomEntriesJsonRule validates them.
        $entries = json_decode($this->input('entries'), true);
        if (is_array($entries)) {
            foreach ($entries as &$block) {
                if (! isset($block['items']) || ! is_array($block['items'])) {
                    continue;
                }
                foreach ($block['items'] as &$item) {
                    if (isset($item['expected_amt'])) {
                        $item['expected_amt'] = $this->parseMoney($item['expected_amt']);
                    }
                }
            }
            $this->merge([
                'entries' => json_encode($entries),
            ]);
        }
    }

    private function parseMoney($value)
    {
        // Remove commas and convert to float
        return $value ? floatval(str_replace(',', '', $value)) : null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'project_id' => 'nullable|numeric',
            'customer_id' => 'required|numeric',
            'description' => 'required|string',
            'status' => 'required|in:draft,active',
            'organization_branch_id' => ['nullable', Rule::exists('mysql2.organization_branches', 'id')->where('organization_id', auser()->active_organization_id)],

            'brk_lines' => ['required', 'json', new OtherItemJsonRule],
            'total_amt_breakdown_inp' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',

            'expected_date' => 'nullable|required_if:type,onetime|date',
            'weekday' => 'nullable|required_if:type,weekly|in:1,2,3,4,5,6,7|numeric',
            'range_date' => [
                'required_unless:type,onetime',
                function ($attribute, $value, $fail) {
                    $type = request()->input('type');
                    $weekday = (int) request()->input('weekday');

                    if ($type === 'onetime') {
                        return; // Bypass validation for 'onetime' type
                    }

                    if (empty($value)) {
                        $fail('The date range is required for the selected type.');

                        return;
                    }

                    if (! preg_match('/^\d{2}\/\d{2}\/\d{4}\s*-\s*\d{2}\/\d{2}\/\d{4}$/', $value)) {
                        $fail('Invalid date range format. Check the format MM/DD/YYYY - MM/DD/YYYY');

                        return;
                    }

                    $dateParts = explode(' - ', $value);
                    if (count($dateParts) !== 2) {
                        $fail('Missing date range.');

                        return;
                    }

                    $startDate = trim($dateParts[0]);
                    $endDate = trim($dateParts[1]);

                    if (! empty($this->input('range_date'))) {
                        $parsedStartDate = Carbon::parse($startDate);
                        $parsedEndDate = Carbon::parse($endDate);

                        $expectedDate = $parsedStartDate;

                        if (! empty($this->input('expected_date'))) {
                            $expectedDate = Carbon::parse($this->input('expected_date'));
                        }

                        if (! $expectedDate->between($parsedStartDate, $parsedEndDate)) {
                            $fail('Expected date should be within the range date.');
                        }
                    }

                    $startDateObj = \DateTime::createFromFormat('m/d/Y', $startDate);
                    $endDateObj = \DateTime::createFromFormat('m/d/Y', $endDate);

                    if (! $startDateObj || ! $endDateObj) {
                        $fail('Invalid date range format. Not MM/DD/YYYY');
                    } elseif ($startDateObj > $endDateObj) {
                        $fail('Start date must be before the end date.');
                    }

                    if ($type === 'weekly') {
                        $actualWeekday = (int) $startDateObj->format('N');

                        // Case 1: Start and end are the same day but weekday doesn't match
                        if ($startDateObj == $endDateObj && $weekday && $weekday !== $actualWeekday) {
                            return $fail('The selected weekday does not match the date in the range. No entries would be created.');
                        }

                        // Case 2: Range does not include the selected weekday at all
                        if ($weekday) {
                            $coversSelectedWeekday = false;
                            $current = clone $startDateObj;

                            while ($current <= $endDateObj) {
                                if ((int) $current->format('N') === (int) $weekday) {
                                    $coversSelectedWeekday = true;
                                    break;
                                }
                                $current->modify('+1 day');
                            }

                            if (! $coversSelectedWeekday) {
                                return $fail('The selected weekday does not occur within the specified date range.');
                            }
                        }
                    }
                },
            ],
            'received_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ];
        if (request()->input('type') === 'custom') {
            $rules['entries'] = ['required', 'json', new CustomEntriesJsonRule('inflow_item', 'expected_amt')];
            $rules['brk_lines'] = 'nullable';
            $rules['expected_date'] = 'nullable|date';
            $rules['weekday'] = 'nullable';
            $rules['range_date'] = 'nullable';
        }
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'total_amt_breakdown_inp.regex' => 'Total amount breakdown invalid format. (use XX.XX format)',
            'total_amt_breakdown_inp.max' => 'Total amount breakdown must not exceed hundred trillion digits.',
            // 'project_id.required' => 'Project field is required.',
            'project_id.exists' => "Project doesn't exist.",
            'customer_id.required' => 'Customer field is required.',
            'customer_id.exists' => "Customer doesn't exist.",
            'total_amt_breakdown_inp.required' => 'Total amount breakdown is required',
            'total_amt_breakdown_inp.numeric' => 'Total amount breakdown must be numeric',
            'frequency.in' => 'Invalid Frequency.',
            'expected_date' => 'Expected Date is required',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
