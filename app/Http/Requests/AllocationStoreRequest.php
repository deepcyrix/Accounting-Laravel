<?php

namespace App\Http\Requests;

use App\Rules\AllocationItemJsonRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Rules\CustomEntriesJsonRule;

class AllocationStoreRequest extends FormRequest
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
        $soLines = json_decode($this->input('so_lines'), true);
        if (is_array($soLines)) {
            foreach ($soLines as &$line) {
                if (isset($line['budget_amt'])) {
                    $line['budget_amt'] = $this->parseMoney($line['budget_amt']);
                }
            }
            // Merge the sanitized JSON back
            $this->merge([
                'so_lines' => json_encode($soLines),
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
                    if (isset($item['budget_amt'])) {
                        $item['budget_amt'] = $this->parseMoney($item['budget_amt']);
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
            'organization_branch_id' => [
                'nullable',
                Rule::exists('mysql2.organization_branches', 'id')
                    ->where('organization_id', auser()->active_organization_id),
            ],
            'project_id' => 'nullable|exists:projects,id',
            'vendor_id' => 'required|exists:vendors,id',
            'purpose' => 'required|string|max:255',
            'requestor' => 'required|string|max:255',
            'status' => 'required|in:draft,active',

            'so_lines' => ['required', 'json', new AllocationItemJsonRule],
            'total_amt_breakdown_inp' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',

            'approx_date' => 'nullable|required_if:frequency,onetime|date',
            'weekday' => 'nullable|required_if:frequency,weekly|in:1,2,3,4,5,6,7|numeric',
            'request_date' => [
                'required',
                // function ($attribute, $value, $fail) {
                //     $rangeDate = request()->input('range_date');
                //     $frequency = request()->input('frequency');

                //     if ($frequency === 'onetime' || empty($rangeDate)) {
                //         return; // Skip if onetime or no range
                //     }

                //     // Ensure valid range format first
                //     $dateParts = explode(' - ', $rangeDate);
                //     if (count($dateParts) !== 2) {
                //         return;
                //     }

                //     $startDateObj = \DateTime::createFromFormat('m/d/Y', trim($dateParts[0]));
                //     $endDateObj   = \DateTime::createFromFormat('m/d/Y', trim($dateParts[1]));
                //     $requestDateObj = \DateTime::createFromFormat('m/d/Y', $value);

                //     if (! $startDateObj || ! $endDateObj || ! $requestDateObj) {
                //         return; // format error already handled in range_date rule
                //     }

                //     // ✅ Check if request_date is outside the range
                //     if ($requestDateObj < $startDateObj || $requestDateObj > $endDateObj) {
                //         $fail('The request date must fall within the selected date range.');
                //     }
                // },
            ],
            'range_date' => [
                'required_unless:frequency,onetime',
                function ($attribute, $value, $fail) {
                    $frequency = request()->input('frequency');
                    $weekday = (int) request()->input('weekday');

                    if ($frequency === 'onetime') {
                        return; // Bypass validation for 'onetime' frequency
                    }

                    if (empty($value)) {
                        $fail('The date range is required for the selected frequency.');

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

                    $startDateObj = \DateTime::createFromFormat('m/d/Y', $startDate);
                    $endDateObj = \DateTime::createFromFormat('m/d/Y', $endDate);

                    if (! $startDateObj || ! $endDateObj) {
                        $fail('Invalid date range format. Not MM/DD/YYYY');
                    } elseif ($startDateObj > $endDateObj) {
                        $fail('Start date must be before the end date.');
                    }

                    if ($frequency === 'weekly') {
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
            'processed_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ];
        if (request()->input('frequency') === 'custom') {
            $rules['entries'] = ['required', 'json', new CustomEntriesJsonRule('budget_item', 'budget_amt')];
            $rules['so_lines'] = 'nullable';
            $rules['approx_date'] = 'nullable|date';
            $rules['weekday'] = 'nullable';
            $rules['range_date'] = 'nullable';
        }
        $rules = array_merge($rules, getSignatoryRules());

        return $rules;
    }

    public function messages()
    {
        $messages = [
            // 'project_id.required' => 'Project is required.',
            'project_id.exists' => 'Project does not exists.',
            'vendor_id.required' => 'Payee is required.',
            'vendor_id.exists' => 'Payee does not exists.',
            'purpose.required' => 'Purpose is required',
            'purpose.max' => 'Purpose has reached maximum characters.',
            'requestor.required' => 'Requestor is required',
            'requestor.max' => 'Requestor has reached maximum characters.',
            'frequency.in' => 'Frequency is invalid.',
            'approx_date.required_if' => 'Approximate Date is required',
            'approx_date.date' => 'Approximate Date invalid format. (MM/DD/YYYY)',
            'processed_date.date' => 'Processed Date invalid format. (MM/DD/YYYY)',
            'total_amt_breakdown_inp.required' => 'Total amount breakdown is required.',
            'total_amt_breakdown_inp.regex' => 'Total amount breakdown invalid format. (use XX.XX format)',
            'total_amt_breakdown_inp.max' => 'Amount must not exceed hundred trillion digits.',
        ];
        $messages = array_merge($messages, getSignatoryMessages());

        return $messages;
    }
}
