<?php

namespace App\Http\Requests;

use App\Models\Organization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PortalOrganizationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $org = Organization::find(vaultout($this->org_id));
        return [
            'organization_name' => ['required', 'max:255'],
            'tin' => ['required', 'string', 'max:40'],
            'website' => ['required', 'url'],
            'email' => [
                'required',
                'email',
                Rule::unique('mysql2.org_profiles', 'email')->ignore($this->org_id)
            ],
            'contact_number' => ['required', 'max:255'],
            'line_one' => ['required', 'max:255'],
            'line_two' => ['nullable', 'max:255'],
            'country' => ['required'],
            'region' => ['required'],
            'city' => ['required'],
            'zip' => ['required'],
        ];
    }
}
