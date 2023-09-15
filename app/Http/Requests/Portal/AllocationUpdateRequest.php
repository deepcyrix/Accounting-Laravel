<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class AllocationUpdateRequest extends FormRequest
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
            'status' => 'required|in:draft,submitted',
            'purpose' => 'required|string',
            'requestor' => 'required|string',
            'project' => 'required|string',
            'total_amt_breakdown_inp' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'request_date' => 'required|date',
            'vendor_id' => 'required|exists:vendors,id|different:id',
            'notes' => 'nullable|string',
            'frequency' => 'required|string|in:onetime,daily,weekly,monthly,quarterly,yearly',
            'approx_date' => 'required_if:frequency,onetime|date',
            'range_date' => 'required_if:frequency,!=onetime|string',

            'signatories' => 'nullable|array|min:1',
            'signatories.*.sign_title' => 'nullable|string',
            'signatories.*.sign_name' => 'required_with:signatories.*.sign_title|nullable|string',
            'signatories.*.sign_position' => 'required_with:signatories.*.sign_title|nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'total_amt_breakdown_inp.regex' => 'Budget amount invalid format. (use $XX.XX format)',
            'signatories.*.sign_name.required_with' => 'Signatory name missing.',
            'signatories.*.sign_position.required_with' => 'Signatory position missing.',
        ];
    }
}
