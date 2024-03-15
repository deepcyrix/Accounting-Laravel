<?php

namespace App\Http\Requests\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class InvitationProcessRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->can('create', User::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'first_name' => ['required', 'string', 'max:40'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:mysql2.users', 'unique:mysql2.invitations'],
            'roles' => ['required', 'array', 'min:1'],
            'organizations' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    if ($this->user()->type === 'deepend' && empty($value)) {
                        $fail('Select at least 1 organization');
                    }
                },
                'array',
                'min:1',
            ],
            'position' => ['nullable', 'string'],
        ];

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'first_name.required' => 'First Name is required',
            'first_name.string' => 'First Name must be text',
            'first_name.max' => 'First Name maximum of 40 characters only',
            'last_name.required' => 'Last Name is required',
            'last_name.string' => 'Last Name must be text',
            'last_name.max' => 'Last Name maximum of 50 characters only',
            'email.required' => 'Email is required',
            'email.unique' => 'Email is already taken',
            'roles.required' => 'Select at least 1 role',
        ];

        return $messages;
    }
}
