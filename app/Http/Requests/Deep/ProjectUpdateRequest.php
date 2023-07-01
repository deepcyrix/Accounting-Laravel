<?php

namespace App\Http\Requests\Deep;

use Illuminate\Foundation\Http\FormRequest;

class ProjectUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'start' => 'required|date',
            'due' => 'required|date',
            'name' => 'required|string',
            'organization_id' => 'required|exists:mysql2.organizations,id',
            'remarks'=> 'nullable|string',
        ];
    }
}
