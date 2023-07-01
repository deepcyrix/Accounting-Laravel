<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', Rule::unique('mysql2.roles')->ignore($this->role)],
            'permissions' => ['required', 'exists:mysql2.permissions,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => 'Role field is required!',
            'permissions.required' => 'Permission field is required!',
            'permissions.exists' => 'Permission Module Does not Exist!',
        ];
    }
}
