<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class OtherInflowUpdateRequest extends FormRequest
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
            'description' => 'required|string|max:255',
            'expected_amt' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'actual_amt' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'frequency' => 'required|string|in:onetime,daily,weekly,monthly,quarterly,yearly',
            'expected_date' => 'nullable|required_if:frequency,onetime|date',
            'range_date' => 'nullable|required_if:frequency,!=onetime|string',
            'received_date' => 'nullable|date',
            'notes' => 'nullable|string|max:255',
            'project_id' => 'required|exists:projects,id',
        ];
    }
}
