<?php

namespace App\Http\Requests\PaymentRequest;

use Illuminate\Foundation\Http\FormRequest;

class PrfReviewRequest extends FormRequest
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
        return [
            'cipher' => 'required|string',
            'has_tax_code' => 'required|in:1,0',
            'exp_item_group' => 'required|array|min:1',
            'exp_item_group.*.input_tax_type' => 'required|in:cgne,cge,dpg,ig,dps,srn,oth',
            'exp_item_group.*.input_tax' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'cgne' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'cge' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'dpg' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'ig' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'dps' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'srn' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'oth' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'total_purchases' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'cgne_it' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'cge_it' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'dpg_it' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'ig_it' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'dps_it' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'srn_it' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'oth_it' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'total_taxes' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'grand_total' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            'ewt' => 'required_if:has_tax_code,1|regex:/^\d+(\.\d{1,2})?$/',
            'lewt_amt' => 'required_if:has_tax_code,1|regex:/^\d+(\.\d{1,2})?$/',
        ];
    }

    public function messages()
    {
        return [
            'exp_item_group.*.input_tax_type.required' => 'Input tax type field is required',
            'exp_item_group.*.input_tax.required' => 'Input tax field is required',
            'exp_item_group.*.input_tax.regex' => 'Input tax field is invalid. (use XX.XX format)',
        ];
    }
}
