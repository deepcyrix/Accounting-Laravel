<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class ProjectStoreRequest extends FormRequest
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
            'start' => 'required|date',
            'due' => 'required|date',
            'name' => 'required|string',
            'organization_id' => 'required|exists:mysql2.organizations,id',
            'amount' => 'nullable|integer',
            'remarks'=> 'nullable|string',
        ];

        return $rules;
    }
}
