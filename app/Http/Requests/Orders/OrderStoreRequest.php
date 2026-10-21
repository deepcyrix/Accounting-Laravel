<?php

namespace App\Http\Requests\Orders;

use App\Support\OrderCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Authoritative validation for an order Create/Edit POST.
 *
 * Two jobs. First, the particular (line item) array: OrderItemInput's rules() are
 * optimistic inline feedback only, so this is what actually rejects a bad POST. The
 * load-bearing constraint here is that item_id is scoped to the active
 * organization. Breakdown quantities are deliberately NOT summed against the line
 * quantity -- see the note on `item_group.*.breakdowns` in rules().
 *
 * Second, and just as load-bearing, the scalar document fields. These were carried
 * by the SalesOrderStoreRequest / SalesOrderUpdateRequest pair this class replaces.
 * They are NOT optional: `date`, `status` and `customer_id` back NOT NULL columns
 * on sales_orders, so dropping their rules turns a missing field into a database
 * error surfaced as the generic "Something went wrong" flash instead of a message
 * naming the field.
 *
 * `total_amount` is deliberately absent. It was browser-supplied and is now derived
 * server-side from the persisted line amounts, so there is nothing to validate.
 */
class OrderStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The catalog table the module's rows are drawn from.
     *
     * OrderCatalog::forModule() is the only place allowed to know that Job Orders
     * draw from service_items and Sales Orders from product_items. It accepts a
     * bare module slug or a full route name, because FormRequest gets
     * $this->route()->getName() -- 'portal.job-orders.store', not 'job-orders'.
     * moduleCategory() must NOT be used here: it indexes its array with no
     * fallback, so a route name yields null and the catalog silently falls back
     * to the product list, which would fail every Job Order save against the
     * wrong table.
     */
    public function catalogTable(): string
    {
        return OrderCatalog::forModule($this->route()?->getName() ?? 'sales-orders')['table'];
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $catalog = OrderCatalog::forModule($this->route()?->getName() ?? 'sales-orders');
        $user = auser();
        // If no authenticated user (e.g. tests), default to requiring item_id
        // (old behavior). In production there's always a user.
        $hasCatalogPermission = $user && method_exists($user, 'can')
            ? $user->can($catalog['permission'])
            : true;

        $rules = [
            // ---- scalar document fields -------------------------------------
            // Carried from the SalesOrderStoreRequest pair this replaces. date,
            // status and customer_id back NOT NULL columns on sales_orders.
            'date' => ['required', 'date'],
            'status' => ['required', 'in:draft,sent'],
            'customer_id' => ['required', 'exists:customers,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'organization_branch_id' => [
                'nullable',
                Rule::exists('mysql2.organization_branches', 'id')
                    ->where('organization_id', auser()->active_organization_id),
            ],
            'code_optional' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9 _\-()]+$/'],

            // ---- particulars (line items) -----------------------------------
            'item_group' => ['required', 'array', 'min:1'],

            // The org clause is not optional hardening, it is the tenant boundary.
            // The item NAME is browser-posted (users without the catalog permission
            // type a free-text name), so an unscoped exists would let a crafted
            // payload name any item in any organization.
            // item_id is REQUIRED only when the user has the catalog permission
            // and must pick from the dropdown. Without permission, they type a
            // free-text name and item_id is not provided.
            'item_group.*.item_id' => $hasCatalogPermission
                ? ['required', 'integer', Rule::exists($this->catalogTable(), 'id')
                    ->where('organization_id', auser()->active_organization_id)]
                : ['nullable', 'integer', Rule::exists($this->catalogTable(), 'id')
                    ->where('organization_id', auser()->active_organization_id)],
            'item_group.*.item' => ['required', 'string', 'max:255'],
            'item_group.*.description' => ['required', 'string', 'max:255'],

            // numeric MUST be present on every rule that also carries min/max --
            // its position in the array is irrelevant. Illuminate\Validation\
            // Validator::getSize() decides between a numeric comparison and a
            // mb_strlen() comparison with hasRule($attribute, ['Numeric',
            // 'Integer', 'Decimal']), a lookup over ALL of that attribute's rules.
            // Drop numeric and min:0.01 starts comparing the LENGTH of the text:
            // "0" is one character and 1 >= 0.01, so a zero-cost line sails
            // through. (numeric is listed first here because that is the house
            // convention, not because moving it would change anything.)
            //
            // min:0.01 rather than min:0 because min is inclusive: min:0 accepts a
            // zero-cost line and the order total guard then rejects the whole
            // order for an unrelated-looking reason.
            'item_group.*.quantity' => ['required', 'numeric', 'min:0.01'],

            // The max is a SOFT ceiling, not a reachable one. prepareForValidation
            // parses the field through a double, and (float) of 999999999999999.99
            // rounds up to 1000000000000000, so the last hundred dollars of the
            // bound cannot be typed. It is kept because it still rejects a pasted
            // 16-digit number, and a DB decimal column would reject anything larger
            // anyway; do not read it as the enforced limit.
            'item_group.*.unit_cost_display' => ['required', 'numeric', 'min:0.01', 'max:999999999999999.99'],

            // ONE declaration, on purpose. The plan listed item_group.*.breakdowns
            // twice -- once as nullable|array and once with a cross-field closure --
            // and PHP keeps the LAST assignment for a duplicate key, so the first
            // declaration was dead code.
            //
            // There is deliberately NO sum guard here any more. There used to be a
            // closure rejecting a row whose breakdown quantities exceeded the line
            // quantity; it was removed because it rejected legitimate orders -- a
            // breakdown is a description of how a line was executed, not a
            // partition of its quantity, so a supervisor logging more hours than
            // the ordered quantity is a real thing to record, not a typo to block.
            // Per-breakdown shape is still validated by the two rules below.
            'item_group.*.breakdowns' => ['nullable', 'array'],
            'item_group.*.breakdowns.*.description' => ['nullable', 'string', 'max:255'],
            'item_group.*.breakdowns.*.qty' => ['nullable', 'numeric'],
        ];

        // Signatories are posted by _partials.signatories.create-page on all four
        // order forms, and they were validated by the SalesOrderStoreRequest pair
        // this class replaces. Without these, a half-filled signatory row
        // (a sign_title with no sign_name) persists with an empty name instead of
        // being rejected. Merged the same way the legacy pair merged them.
        return array_merge($rules, getSignatoryRules());
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $messages = [
            // ---- scalar document fields -------------------------------------
            // Wording carried from the SalesOrderStoreRequest pair. Note
            // status.required and status.in did NOT exist there -- the legacy pair
            // validated 'status' but supplied no message for it, so Laravel fell
            // back to its generic text. These are new, deliberately, because a
            // status is required and a bare generic message is not actionable.
            'date.required' => 'Date is required.',
            'date.date' => 'Date entered invalid format.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status is invalid.',
            'customer_id.required' => 'Customer field is required.',
            'customer_id.exists' => "Customer doesn't exist.",
            'project_id.exists' => "Project doesn't exist.",
            'code_optional.max' => 'Reference code must not exceed 30 characters.',
            'code_optional.regex' => 'Reference code may only contain letters, numbers, spaces, underscores, dashes, and parentheses.',

            // ---- particulars (line items) -----------------------------------
            'item_group.required' => 'At least 1 item is required.',
            'item_group.min' => 'At least 1 item is required.',
            'item_group.*.item_id.required' => 'Please select an item for :attribute.',
            'item_group.*.item_id.exists' => 'The selected item for :attribute is not available.',
            'item_group.*.item.required' => 'The Item field is required.',
            'item_group.*.item.max' => 'The Item field has reached maximum character.',
            'item_group.*.description.required' => 'The Description field is required for :attribute.',
            'item_group.*.description.max' => 'The Description field has reached maximum character.',
            'item_group.*.quantity.required' => 'Quantity field is required.',
            'item_group.*.quantity.numeric' => 'Quantity field must be numeric.',
            'item_group.*.quantity.min' => 'Quantity must be greater than zero.',
            'item_group.*.unit_cost_display.required' => 'Unit Cost field is required.',
            'item_group.*.unit_cost_display.numeric' => 'Unit Cost field must be numeric.',
            'item_group.*.unit_cost_display.min' => 'Unit Cost must be greater than zero.',
            'item_group.*.unit_cost_display.max' => 'Unit Cost field must not exceed hundred trillion digits.',
        ];

        // Signatory messages, merged exactly as the legacy pair merged them.
        return array_merge($messages, getSignatoryMessages());
    }

    /**
     * Parse a posted display string such as "1,250.00" into a plain decimal
     * STRING before the numeric rules run.
     *
     * This is a server-side request, not the Livewire component: the component
     * deliberately never rewrites the field the user is typing into
     * (OrderItemInput::calculateTotals), but here the parsed value is what
     * reaches the rule, and `numeric` rejects "1,250.00" outright because
     * is_numeric() is false for a comma. prepareForValidation is protected, so
     * the tests reach it by reflection -- the same method a real request
     * lifecycle calls.
     *
     * The result is a string and not a float ON PURPOSE. Validator::getSize()
     * hands the value to brick/math's BigNumber::of() for the min/max
     * comparison, and BigNumber::of() emits a deprecation for a float argument
     * ("will be removed in 0.15"). A float here therefore wrote a WARNING into
     * the log on every order save. A decimal string compares identically and is
     * silent.
     *
     * quantity gets the same treatment for the same reason, and because a form
     * POST is not the only way in: a JSON body decodes 2.5 as a real float, and
     * Validator::getSize()'s trim() hands a non-string straight through, so that
     * float reaches BigNumber::of() and trips the deprecation on a rule the
     * request does not rewrite. Only an actual float is cast -- a posted string
     * is already what the comparison wants and is left exactly as typed.
     */
    protected function prepareForValidation(): void
    {
        $rows = $this->input('item_group');

        if (! is_array($rows)) {
            return;
        }

        foreach ($rows as $index => $row) {
            if (! is_array($row)) {
                continue;
            }

            if (isset($row['unit_cost_display'])) {
                $rows[$index]['unit_cost_display'] = number_format(
                    round((float) str_replace(',', '', (string) $row['unit_cost_display']), 2),
                    2,
                    '.',
                    ''
                );
            }

            // Not rounded: this is a type change, not a rewrite. Casting to string
            // at PHP's default precision also snaps 0.30000000000000004 back to
            // '0.3', which is the only place a JSON float gets cleaned up.
            if (isset($row['quantity']) && is_float($row['quantity'])) {
                $rows[$index]['quantity'] = (string) $row['quantity'];
            }
        }

        $this->merge(['item_group' => $rows]);
    }
}
