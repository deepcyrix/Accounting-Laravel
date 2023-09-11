<?php

namespace App\Http\Requests;

use App\Models\Organization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PortalOrganizationUpdateRequest extends FormRequest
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
        $organization = Organization::find(vaultout($this->org_id));
        $rules = [
            'organization_name' => ['required', 'max:255'],
            'tin' => ['required', 'string', 'max:40'],
            'website' => ['nullable', 'url'],
            'contact_number' => ['nullable', 'max:255'],
            'line_one' => ['required', 'max:255'],
            'line_two' => ['nullable', 'max:255'],
            'country' => ['required'],
            'region' => ['required'],
            'city' => ['required'],
            'zip' => ['required'],
        ];

        if ($organization->profile) {
            $rules['email'] = ['required', 'email', Rule::unique('mysql2.org_profiles', 'email')->ignore($organization->profile->id)];
        }

        return $rules;
    }
}
