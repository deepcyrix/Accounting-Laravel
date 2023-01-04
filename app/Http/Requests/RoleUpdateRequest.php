<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleUpdateRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'name' =>['required', Rule::unique('mysql2.roles')->ignore($this->role)],
            'permissions' => 'required|exists:mysql2.permissions,name',
        ];
    }

    public function messages()
    {
        return [
            'role.required' => 'Role field is required!',
            'permissions.required' => 'Permission field is required!',
            'permissions.exists' => 'Permission Module Does not Exist!',
        ];
    }
}
