<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class PcaQuickStoreRequest extends FormRequest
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
        $rules = [
            'project' => 'required|max:255|string',
            'requestor' => 'required|max:255|string',
            'status' => 'required|in:draft,submitted',
            'budget_amt' => 'required|numeric',
            'purpose' => 'required|max:255|string',
            'request_date' => 'required|date',
            'sign_title_*' => 'nullable',
            'sign_name_*' => 'required_with:sign_title_*|nullable',
            'sign_position_*' => 'required_with:sign_title_*|nullable',
        ];
    }

    public function messages()
    {
        $messages = [
            'purpose.required' => 'Purpose field is required.',
            'budget_amt.required' => 'Budget Amount field is required.',
            'requestor.required' => 'Requestor is required.',
            'sign_name_*.required_with' => 'Signatory name missing.',
            'sign_position_*.required_with' => 'Signatory position missing.',
        ];
    }
}
