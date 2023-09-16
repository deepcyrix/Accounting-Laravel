<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'project' => 'required|string',
            'vendor_id' => 'required|exists:vendors,id',
            'purpose' => 'required|string',
            'requestor' => 'required|string',

            'so_lines' => 'required|json',
            'total_amt_breakdown_inp' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',

            'frequency' => 'required|string|in:onetime,daily,weekly,monthly,quarterly,yearly',
            'approx_date' => 'nullable|required_if:frequency,!=weekly|date',
            'weekday' => 'nullable|required_if:frequency,weekly|in:1,2,3,4,5,6,7|numeric',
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
            'processed_date' => 'nullable|date',
            'notes' => 'nullable|string',

            'signatories' => 'nullable|array|min:1',
            'signatories.*.sign_title' => 'nullable|string',
            'signatories.*.sign_name' => 'required_with:signatories.*.sign_title|nullable|string',
            'signatories.*.sign_position' => 'required_with:signatories.*.sign_title|nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'total_amt_breakdown_inp.regex' => 'Total amount breakdown invalid format. (use $XX.XX format)',
            'signatories.*.sign_name.required_with' => 'Signatory name missing.',
            'signatories.*.sign_position.required_with' => 'Signatory position missing.',
        ];
    }
}
