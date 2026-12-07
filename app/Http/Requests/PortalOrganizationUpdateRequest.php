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
    protected function prepareForValidation(): void
    {
        $this->merge([
            'fiscal_year_start' => $this->fiscal_year_start ?: null,
        ]);
    }

    public function rules()
    {
        $organization = Organization::find(decrypt($this->org_id));
        $rules = [
            'organization_name' => ['required', 'max:255'],
            'tin' => ['nullable', 'string', 'max:40'],
            'website' => ['nullable', 'url'],
            'contact_number' => ['nullable', 'max:255'],
            'fiscal_year_start' => ['nullable', 'date'],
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
            $rules['email'] = ['nullable', 'email', Rule::unique('mysql2.org_profiles', 'email')->ignore($organization->profile->id)];
        }

        if ($this->sender_name || $this->sender_email || $this->instruction) {
            $rules['sender_email'] = ['nullable', 'email', Rule::unique('mysql.invoice_email_settings', 'sender_email')->ignore($organization->invoiceEmailSetting?->id)];
            $rules['sender_name'] = ['nullable', 'max:255'];
            $rules['instruction'] = ['nullable', 'max:3000'];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'organization_name.required' => 'Organization name field is required.',
            'organization_name.max' => 'Organization name field has reached the maximum characters.',
            'tin.max' => 'TIN field has reached maximum characters.',
            'website.url' => 'Website field invalid URL has been input.',
            'contact_number.max' => 'Contact Number field has reached maximum characters.',
            'fiscal_year_start.date' => 'Fiscal Year Start field must be a valid date.',
            'line_one.max' => 'Line One field has reached maximum characters.',
            'line_two.max' => 'Line Two field has reached maximum characters.',
            'email.requied' => 'Billing Email field is required.',
            'email.email' => 'Billing Email field invalid format of email.',
            'email.unique' => 'Billing Email has already been taken.',
            'sender_email.email' => 'Sender Email field invalid format of email.',
            'sender_email.unique' => 'Sender Email field has already been taken.',
            'sender_name.max' => 'Sender Name field has reached maximum characters.',
            'instruction.max' => 'Instruction field has reached maximum characters.',
        ];
    }
}
