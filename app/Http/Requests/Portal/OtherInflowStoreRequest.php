<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'project' => 'required|string',
            'customer' => 'required|string',
            'description' => 'required|string',

            'brk_lines' => 'required|json',
            'total_amt_breakdown_inp' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',

            'frequency' => 'required|string|in:onetime,daily,weekly,monthly,quarterly,yearly',
            'expected_date' => 'nullable|required_if:frequency,!=weekly|date',
            'range_date' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    $frequency = request()->input('frequency');

                    if ($frequency === 'onetime') {
                        return; // Bypass validation for 'onetime' frequency
                    }

                    if (empty($value)) {
                        $fail('The date range is required for the selected frequency.');
                        return;
                    }

                    if (!preg_match('/^\d{2}\/\d{2}\/\d{4}\s*-\s*\d{2}\/\d{2}\/\d{4}$/', $value)) {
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

                    if (!$startDateObj || !$endDateObj) {
                        $fail('Invalid date range format. Not MM/DD/YYYY');
                    } elseif ($startDateObj > $endDateObj) {
                        $fail('Start date must be before the end date.');
                    }
                },
            ],

            'weekday' => 'nullable|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday|string',
            'year' => 'nullable|required_if:frequency,yearly|date_format:Y',
            //quarter required variables
            'quarter' => 'nullable|required_if:frequency,quarterly|integer|between:1,4',
            'day' => 'nullable|required_if:frequency,quarterly|integer|between:1,31',
            'month' => [
                'nullable',
                'required_if:frequency,quarterly',
                'integer',
                'between:1,12',
                function ($attribute, $value, $fail) {
                    $quarter = $this->input('quarter');
                    $validMonths = $this->getValidMonthsForQuarter($quarter);
                    if (!in_array($value, $validMonths)) {
                        $fail('Invalid month for the selected quarter.');
                    }
                }
            ],

            'received_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ];
    }
}
