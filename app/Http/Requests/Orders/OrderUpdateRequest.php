<?php

namespace App\Http\Requests\Orders;

use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;

/**
 * OrderStoreRequest plus ownership scoping, for an update.
 *
 * The posted item_group.*.id and item_group.*.breakdowns.*.id are client
 * supplied. The legacy save path used them as updateOrCreate where-clauses
 * (BaseOrderController.php:565 and :580 take the key straight from client JSON),
 * so a crafted payload could move another order's line -- or one of its
 * breakdowns -- onto this order, and the trailing whereNotIn at :589-595 then
 * deleted the victim's children.
 *
 * A line id must already belong to the order being written. A breakdown id must
 * already belong to that same row's line: allowing a breakdown id under a
 * different line is the same re-parenting one level down.
 */
class OrderUpdateRequest extends OrderStoreRequest
{
    /**
     * The rules for writing to an existing order.
     *
     * NOT a drop-in for rules(): a caller that validates with rules() on an
     * update gets the store rules and no ownership check, which is the hole this
     * class exists to close. A controller updating an order must use this.
     *
     * The query below is stubbed in tests/Unit/Requests/Orders/OrderItemRulesTest.php
     * with a mocked relation, so this method -- the one a controller and the
     * Feature test both call -- is executed rather than transcribed. The mapping it
     * feeds stays in rulesForLines() so the ownership logic can also be driven
     * straight from a payload, without going near a database.
     *
     * @return array<string, mixed>
     */
    public function rulesForOrder(SalesOrder $order): array
    {
        return $this->rulesForLines($order->salesOrderItems()->with('itemBreakdowns')->get());
    }

    /**
     * The update rules for a set of the order's own lines.
     *
     * @param  Collection<int, SalesOrderItem>  $lines
     * @return array<string, mixed>
     */
    public function rulesForLines(Collection $lines): array
    {
        $lineIds = $lines->pluck('id')->all();

        // Breakdown ids are grouped by the line they belong to, so a breakdown id
        // is only acceptable on the same line it already lives under. A new line
        // (no id) therefore accepts no breakdown id at all.
        $breakdownIdsByLine = $lines->mapWithKeys(fn (SalesOrderItem $line) => [
            (string) $line->id => $line->itemBreakdowns
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all(),
        ]);

        $rules = $this->rules();

        // Rule::in() is a Stringable, not a RuleContract, so the validator
        // stringifies it and the failure is reported under the rule name 'in' --
        // which is what messages() keys the custom text on.
        $rules['item_group.*.id'] = ['nullable', 'integer', Rule::in($lineIds)];

        $rules['item_group.*.breakdowns.*.id'] = [
            'nullable',
            'integer',
            function (string $attribute, mixed $value, callable $fail) use ($breakdownIdsByLine) {
                if ($value === null || $value === '') {
                    return;
                }

                // "item_group.0.breakdowns.2.id" -> line index 0
                $lineIndex = (int) str($attribute)->after('item_group.')->before('.breakdowns.')->toString();
                $lineId = $this->input("item_group.{$lineIndex}.id");

                $allowed = $lineId === null ? [] : ($breakdownIdsByLine[(string) $lineId] ?? []);

                if (! in_array((int) $value, $allowed, true)) {
                    $fail('This breakdown could not be verified against its line. Reload the page and try again.');
                }
            },
        ];

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'item_group.*.id.in' => 'One of the items no longer belongs to this order. Reload the page and try again.',
        ]);
    }
}
