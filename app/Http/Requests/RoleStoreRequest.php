<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role' => ['required', 'unique:mysql2.roles,name'],
            'permissions' => ['required', 'exists:mysql2.permissions,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'permissions.exists' => 'Permission Module Does not Exist!',
        ];
    }
}
