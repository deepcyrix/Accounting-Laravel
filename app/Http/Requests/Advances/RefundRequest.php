<?php

namespace App\Http\Requests\Advances;

use Illuminate\Foundation\Http\FormRequest;

class RefundRequest extends FormRequest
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
        if ($this->has('cash_reimbursed')) {
            $this->merge([
                'cash_reimbursed' => $this->parseMoney($this->input('cash_reimbursed')),
            ]);
        }
        if ($this->has('cash_returned')) {
            $this->merge([
                'cash_returned' => $this->parseMoney($this->input('cash_returned')),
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
    public function rules(): array
    {
        $base = [
            'cacode' => 'required|alpha_num',
            'attachment' => 'nullable|required_if:mode,create|file|mimes:docx,doc,txt,jpg,jpeg,png,pdf',
        ];

        if ($this->has('cash_reimbursed')) {
            return array_merge($base, [
                'cash_reimbursed' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
                'reimburser' => 'required|string',
                'reimbursed_date' => 'required|date',
            ]);
        }

        if ($this->has('cash_returned')) {
            return array_merge($base, [
                'cash_returned' => 'required|regex:/^\d+(\.\d{1,2})?$/|max:999999999999999.99',
                'receiver' => 'required|string',
                'returned_date' => 'required|date',
            ]);
        }

        // Default: force one of them
        return array_merge($base, [
            'cash_reimbursed' => 'required_without:cash_returned',
            'cash_returned' => 'required_without:cash_reimbursed',
        ]);
    }

    public function messages(): array
    {
        $shared = [
            'cacode.required' => 'Cash Advance entry is required',
            'attachment.mimes' => 'The file must be a JPG, JPEG, PDF, DOCX or PNG file.',
            'attachment.required_if' => 'The file is required',
        ];

        if ($this->has('cash_reimbursed')) {
            return array_merge($shared, [
                'cash_reimbursed.required' => 'Cash reimbursed is required.',
                'cash_reimbursed.regex' => 'Cash reimbursed invalid format. (use XX.XX)',
                'cash_reimbursed.max' => 'Cash reimbursed must not exceed hundred trillion digits.',
                'reimburser.required' => 'Reimbursed by is required.',
                'reimburser.string' => 'Reimbursed by must be a text.',
                'reimbursed_date.required' => 'Reimbursed date is required.',
                'reimbursed_date.date' => 'Invalid reimbursed date format.',
            ]);
        }

        if ($this->has('cash_returned')) {
            return array_merge($shared, [
                'cash_returned.required' => 'Cash returned is required.',
                'cash_returned.regex' => 'Cash returned invalid format. (use XX.XX)',
                'cash_returned.max' => 'Cash returned must not exceed hundred trillion digits.',
                'receiver.required' => 'Receiver is required.',
                'receiver.string' => 'Receiver must be a text.',
                'returned_date.required' => 'Returned date is required.',
                'returned_date.date' => 'Invalid returned date format.',
            ]);
        }

        return array_merge($shared, [
            'cash_reimbursed.required_without' => 'Either cash reimbursed or cash returned is required.',
            'cash_returned.required_without' => 'Either cash reimbursed or cash returned is required.',
        ]);
    }
}
