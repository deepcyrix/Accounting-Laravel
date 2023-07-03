<?php

namespace App\Http\Requests\Portal;

use App\Rules\OrderItemJsonRule;
use Illuminate\Foundation\Http\FormRequest;

class SalesOrderStoreRequest extends FormRequest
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
            // 'client_id' => 'required|exists:clients,id',
            // 'code' => 'required|unique:sales_orders,code|max:255|string',
            'date' => 'required|date',
            'total_amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'status' => 'required|in:draft,sent',
            'customer_id' => 'required|exists:customers,id',
            'project_id' => 'required|exists:projects,id',
            'so_lines' => ['required', new OrderItemJsonRule],
            // 'so_item_group' => 'required|array|min:1',
            // 'so_item_group.*.so_item' => 'required|required|string',
            // 'so_item_group.*.so_description' => 'nullable|required|string',
            // 'so_item_group.*.so_qty' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            // 'so_item_group.*.so_unit_type' => 'nullable|string|max:5',
            // 'so_item_group.*.so_unit_cost' => 'required|regex:/^\d+(\.\d{1,2})?$/',
        ];
    }
}
