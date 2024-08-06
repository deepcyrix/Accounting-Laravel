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
        $organization = Organization::find(decrypt($this->org_id));
        $rules = [
            'organization_name' => ['required', 'max:255'],
            'tin' => ['nullable', 'string', 'max:40'],
            'website' => ['nullable', 'url'],
            'contact_number' => ['nullable', 'max:255'],
            'line_one' => ['nullable', 'max:255'],
            'line_two' => ['nullable', 'max:255'],
            'country' => ['nullable'],
            'region' => ['nullable'],
            'city' => ['nullable'],
            'zip' => ['nullable'],
        ];

        // Add the 'required' rule dynamically if any of the specified fields have values
        $fields = ['line_one', 'line_two', 'country', 'region', 'city', 'zip'];
        foreach ($fields as $field) {
            if (! empty(request($field))) {
                $rules[$field][] = 'required';
            }
        }

        if ($organization->profile) {
            $rules['email'] = ['required', 'email', Rule::unique('mysql2.org_profiles', 'email')->ignore($organization->profile->id)];
        }

        if ($this->sender_name || $this->sender_email || $this->instruction) {
            $rules['sender_email'] = ['nullable','email', Rule::unique('mysql.invoice_email_settings', 'sender_email')->ignore($organization->invoiceEmailSetting?->id)];
            $rules['sender_name'] = ['nullable','max:255'];
            $rules['instruction'] = ['nullable','max:3000'];
        }

        return $rules;
    }
}
