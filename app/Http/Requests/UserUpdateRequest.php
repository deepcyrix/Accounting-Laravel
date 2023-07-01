<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'max:255', 'string'],
            'middle_name' => ['nullable', 'max:255', 'string'],
            'last_name' => ['required', 'max:255', 'string'],
            'suffix' => ['nullable', 'max:5', 'string'],
            'email' => ['required', 'mysql2.unique:users,email','email'],
            'password' => ['nullable'],
            'avatar' => ['nullable', 'file'],
            'phone' => ['nullable', 'unique:mysql2.users,phone', 'max:255', 'string'],
            'birthday' => ['nullable', 'date'],
            'status' => ['required', 'in:online,offline,away,busy'],
            'type' => ['required', 'in:deepend,clientend'],
            'is_active' => ['required', 'boolean'],
            'roles' => ['array'],
        ];
    }
}
