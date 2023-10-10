<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleStoreRequest extends FormRequest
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
            'role' => 'required|unique:mysql.roles,name',
            'permissions' => 'required|exists:permissions,name',
        ];
    }

    public function messages()
    {
        return [
            'permissions.exists' => 'Permission Module Does not Exist!',
        ];
    }
}
