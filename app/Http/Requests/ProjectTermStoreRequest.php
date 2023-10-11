<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectTermStoreRequest extends FormRequest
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
            // 'project_id' => 'required|exists:projects,id',
            'description' => 'nullable|string',
            'demands' => 'nullable|string',
            'amount' => 'nullable|numeric',
            'label' => 'nullable|string',
            'percentage' => 'required|numeric',
            // 'invoice_id' => 'required|exists:invoices,id',
        ];
    }
}
