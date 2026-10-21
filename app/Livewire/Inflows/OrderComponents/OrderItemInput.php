<?php

namespace App\Livewire\Inflows\OrderComponents;

use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\ServiceItem;
use App\Support\OrderCatalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class OrderItemInput extends Component
{
    #[Locked]
    public string $type = 'sales';

    #[Locked]
    public ?int $orderId = null;

    /** @var array<int, array<string, mixed>> */
    public array $items = [];

    /** @var array<int, array{id: int, name: string}> */
    public array $itemOptions = [];

    public float $total = 0.0;

    /**
     * Re-mount token for the per-row TaskSelect children.
     *
     * CORRECTNESS DEPENDENCY, not cosmetics. Every operation that shifts a row's
     * index MUST increment this. The blade derives each child's key as
     * "order-item-{index}-{pickerEpoch}", so a surviving row that slides into a
     * removed row's index reuses that row's child instance and TaskSelect::mount()
     * -- which reads 'preselected' -- never re-runs. The widget would keep showing
     * the deleted item while items.{index}.item_id held the survivor's: the user
     * sees one item and the server persists another. addRow() and removeRow() both
     * do this. A future reorder or bulk remove that forgets is silent data
     * corruption, not a stale render.
     *
     * addBreakRow()/removeBreakRow() deliberately do NOT increment it: they shift
     * breakdown indices, not item row indices, so no picker's key changes. A
     * breakdown is a plain wire:model input, not a child component with a
     * mount()-time snapshot to invalidate. Bumping the epoch there would remount
     * every picker on the page for nothing.
     */
    public int $pickerEpoch = 0;

    public function mount(string $type = 'sales', ?int $orderId = null): void
    {
        $this->type = $type === 'service' ? 'service' : 'sales';
        $this->orderId = $orderId;

        // The docblock is load-bearing for static analysis, not decoration:
        // itemOptionsQuery() is declared to return a plain Builder, so without it
        // the collection element type degrades to Model and every $item->id in the
        // closure below is an unknown property.
        /** @var Collection<int, ProductItem|ServiceItem> $options */
        $options = $this->itemOptionsQuery()->get();

        $this->itemOptions = $options->map(fn ($item) => [
            'id' => $item->id,
            'name' => $item->name,
        ])->all();

        $old = old('item_group');

        if (is_array($old) && $old !== []) {
            $this->items = array_values(array_map(
                fn ($row) => $this->hydrateRow((array) $row),
                $old
            ));
        } elseif ($orderId) {
            $this->items = $this->loadOrderRows($orderId);
        }

        if ($this->items === []) {
            $this->addRow();
        }

        $this->calculateTotals();
    }

    // ----------------------------------------------------------------- catalog

    public function itemModel(): string
    {
        return OrderCatalog::for($this->type)['model'];
    }

    public function itemOptionsQuery(): Builder
    {
        $model = $this->itemModel();

        return $model::organizationWide()
            ->orderBy('name')
            ->select(['id', 'name']);
    }

    public function masterListUrl(): string
    {
        return route(userside().'.'.OrderCatalog::for($this->type)['slug'].'.index');
    }

    public function masterListLabel(): string
    {
        return OrderCatalog::for($this->type)['label'];
    }

    public function catalogPermission(): string
    {
        return OrderCatalog::for($this->type)['permission'];
    }

    // ---------------------------------------------------------- row lifecycle

    public function addRow(): void
    {
        $this->items[] = $this->blankRow();

        $this->pickerEpoch++;
        $this->resetValidation();
        $this->calculateTotals();
    }

    public function removeRow(int $index): void
    {
        if (! array_key_exists($index, $this->items)) {
            return;
        }

        unset($this->items[$index]);
        $this->items = array_values($this->items);

        $this->pickerEpoch++;
        $this->resetValidation();
        $this->calculateTotals();
    }

    public function addBreakRow(int $index): void
    {
        if (! array_key_exists($index, $this->items)) {
            return;
        }

        $this->items[$index]['breakdowns'][] = [
            'id' => null,
            'description' => '',
            'qty' => null,
        ];

        $this->resetValidation();
    }

    public function removeBreakRow(int $index, int $breakIndex): void
    {
        if (! isset($this->items[$index]['breakdowns'][$breakIndex])) {
            return;
        }

        unset($this->items[$index]['breakdowns'][$breakIndex]);
        $this->items[$index]['breakdowns'] = array_values($this->items[$index]['breakdowns']);

        $this->resetValidation();
    }

    /**
     * Fill a row from the catalog item.
     *
     * The query is all this method does that a unit test cannot do; the mapping
     * from a catalog record to row fields lives in rowFieldsFromCatalogItem() so
     * it can be asserted without a database. It is identical for both order types
     * because product_items and service_items share a byte-for-byte identical
     * schema -- OrderCatalog decides only which model is queried.
     */
    public function selectItem(int $index, $itemId): void
    {
        if (! array_key_exists($index, $this->items)) {
            return;
        }

        /** @var ProductItem|ServiceItem $item */
        $item = $this->itemModel()::organizationWide()->findOrFail($itemId);

        // array_merge, not a wholesale replacement of the row: 'id' identifies the
        // persisted sales_order_items line, not the catalog item, so re-picking an
        // item on an existing order must not orphan it. Every merged key already
        // exists on a blank row, so the canonical key order is preserved.
        $this->items[$index] = array_merge(
            $this->items[$index],
            $this->rowFieldsFromCatalogItem($item)
        );

        $this->resetValidation();
        $this->calculateTotals();

        // Notify client-side Alpine component to recalculate subtotals
        $this->dispatch('orderItemUpdated', index: $index);
    }

    /**
     * The row fields a catalog item contributes.
     *
     * PURE: no database, no auth, and no branch on $type. selectItem() is the only
     * caller and does nothing but resolve the model through OrderCatalog and merge
     * this array into the row, which is what makes the product-vs-service
     * guarantee checkable without a DB harness -- build a ProductItem and a
     * ServiceItem carrying the same values and assert both produce identical
     * output. Every key returned already exists on a blank row (see blankRow()),
     * so merging it can never add or reorder a row key.
     *
     * @return array{item_id: mixed, item: string, description: string, quantity: float, unit_cost_display: string, breakdowns: array<int, array{id: null, description: string, qty: mixed}>}
     */
    public function rowFieldsFromCatalogItem(ProductItem|ServiceItem $item): array
    {
        return [
            'item_id' => $item->id,
            'item' => $item->name,
            'description' => $item->description ?? '',
            // duration is decimal(8,2) and the models declare no $casts, so Eloquent
            // hands back the string "2.50". Cast it: a string quantity would reach the
            // wire, compare unequal to 2.5 in the test suite, and post a string into a
            // decimal column. The float also keeps a 2.5 hour line intact through the
            // subtotal, which the old OrderComponent's intval() halved.
            'quantity' => (float) ($item->duration ?? 1),
            'unit_cost_display' => $this->formatMoney((float) $item->amount),
            // A breakdown row here is brand new, so its persisted id is always null.
            // The catalog item's own breakdown id belongs to product_item_breakdowns /
            // service_item_breakdowns, not to sales_order_item_breakdowns, which is
            // what the id column on an order line's breakdown row holds.
            'breakdowns' => collect($item->breakdowns)->map(fn ($breakdown) => [
                'id' => null,
                'description' => $breakdown->description ?? '',
                'qty' => $breakdown->qty,
            ])->all(),
        ];
    }

    /**
     * Event listeners take the dispatched keys as NAMED parameters, not one array.
     *
     * The view calls Livewire.dispatch('selectOrderItem', { index, itemId }) and
     * Livewire re-dispatches the CustomEvent detail as
     * wrap($component)->selectOrderItem(...$detail). In PHP 8.1+ spreading an
     * associative array passes named arguments, so a single `array $payload`
     * parameter never matches and Livewire hands the unmatched parameter to the
     * container, which throws BindingResolutionException.
     *
     * Keep these untyped and named, matching every other #[On] handler here.
     */
    #[On('selectOrderItem')]
    public function selectOrderItem($index, $itemId): void
    {
        $this->selectItem((int) $index, (int) $itemId);
    }

    #[On('removeOrderRow')]
    public function removeOrderRow($index): void
    {
        $this->removeRow((int) $index);
    }

    public function updatedItems(): void
    {
        $this->calculateTotals();
    }

    // ------------------------------------------------------------------- money

    public function calculateTotals(): void
    {
        $total = 0.0;

        foreach ($this->items as $index => $row) {
            // unit_cost_display is READ here, never written. The server parses the
            // user's text into unit_cost and leaves the field alone: a masked input
            // already formats client-side, and echoing a rewritten value back on
            // every keystroke moves the caret and destroys a half-typed entry such
            // as "1,". This is the old OrderComponent's behaviour (formatUnitCost
            // stripped commas into unit_cost and left the display field alone) and
            // it keeps a fresh row's display string empty.
            $row['unit_cost'] = $this->parseMoney($row['unit_cost_display'] ?? null);
            // quantity is deliberately NOT truncated: catalog duration is
            // decimal(8,2), so a 2.5 hour line must survive intact.
            $row['subtotal'] = round((float) ($row['quantity'] ?? 0) * $row['unit_cost'], 2);

            $this->items[$index] = $row;
            $total += $row['subtotal'];
        }

        $this->total = round($total, 2);
    }

    /** Parse a display string such as "1,250.00" into a float. */
    public function parseMoney(?string $value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }

        return round((float) str_replace(',', '', $value), 2);
    }

    /**
     * Format a float into a display string such as "1,250.00".
     *
     * The only writer of unit_cost_display. Called when a catalog item is picked
     * and when an existing order's lines are loaded -- never while the user is
     * typing.
     */
    public function formatMoney(float $value): string
    {
        return number_format($value, 2, '.', ',');
    }

    // -------------------------------------------------------------- validation

    public function prepareForValidation($attributes): array
    {
        // (array) for the same reason the per-row is_array() guard is there: this
        // method takes raw request data, and a string where an array was expected
        // is a fatal foreach() on an argument of type string, not a validation
        // error the user could act on.
        foreach ((array) ($attributes['items'] ?? []) as $index => $row) {
            if (! is_array($row) || ! array_key_exists('unit_cost_display', $row)) {
                continue;
            }

            $attributes['items'][$index]['unit_cost_display'] = $this->parseMoney($row['unit_cost_display']);
        }

        return $attributes;
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            // numeric MUST precede min/max. Without it Laravel compares string
            // LENGTH, so "9" passes max: while "1000" fails it for the wrong
            // reason, and min: rejects nothing.
            'items.*.item_id' => ['required', 'integer'],
            'items.*.item' => ['required', 'string', 'max:255'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_cost_display' => ['required', 'numeric', 'min:0.01', 'max:999999999999999.99'],
            'items.*.breakdowns.*.description' => ['nullable', 'string', 'max:255'],
            'items.*.breakdowns.*.qty' => ['nullable', 'numeric'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.*.item_id.required' => 'Please select an item.',
            'items.*.item.required' => 'Please enter an item name.',
            'items.*.item.max' => 'The Item field has reached maximum character.',
            'items.*.description.required' => 'The Description field is required.',
            'items.*.description.max' => 'The Description field has reached maximum character.',
            'items.*.quantity.required' => 'Quantity field is required.',
            'items.*.quantity.numeric' => 'Quantity field must be numeric.',
            'items.*.quantity.min' => 'Quantity must be greater than zero.',
            'items.*.unit_cost_display.required' => 'Unit Cost field is required.',
            'items.*.unit_cost_display.numeric' => 'Unit Cost field must be numeric.',
        ];
    }

    /**
     * Optimistic gate before the surrounding plain form submits. The
     * authoritative check is the FormRequest pair; this exists so the user sees
     * problems before a full page POST.
     */
    #[On('validate-form')]
    public function validateForm(): void
    {
        $this->calculateTotals();

        if ($this->total <= 0) {
            $this->dispatch('form-validated', isValid: false, errors: [
                'total' => ['Total amount must be greater than zero.'],
            ]);

            return;
        }

        $validator = validator(
            $this->prepareForValidation($this->all()),
            $this->rules(),
            $this->messages()
        );

        $this->resetValidation();

        if ($validator->fails()) {
            $this->dispatch('form-validated', isValid: false, errors: $validator->errors()->toArray());

            return;
        }

        $this->dispatch('form-validated', isValid: true, errors: []);
    }

    // --------------------------------------------------------------- internals

    public function render()
    {
        return view('livewire.inflows.order-components.order-item-input');
    }

    protected function blankRow(): array
    {
        return [
            'id' => null,
            'item_id' => null,
            'item' => '',
            'description' => '',
            'quantity' => 1,
            'unit_cost_display' => '',
            'unit_cost' => 0.0,
            'subtotal' => 0.0,
            'breakdowns' => [],
        ];
    }

    protected function hydrateRow(array $row): array
    {
        return [
            'id' => $row['id'] ?? null,
            'item_id' => $row['item_id'] ?? null,
            'item' => $row['item'] ?? '',
            'description' => $row['description'] ?? '',
            'quantity' => $row['quantity'] ?? 1,
            'unit_cost_display' => $row['unit_cost_display'] ?? '',
            'unit_cost' => 0.0,
            'subtotal' => 0.0,
            'breakdowns' => array_values(array_map(fn ($breakdown) => [
                'id' => $breakdown['id'] ?? null,
                'description' => $breakdown['description'] ?? '',
                'qty' => $breakdown['qty'] ?? null,
            ], (array) ($row['breakdowns'] ?? []))),
        ];
    }

    /**
     * Load an existing order's lines.
     *
     * SalesOrder is correct for both order types: Job Orders are rows in the same
     * model, distinguished by their `category` column, and share the
     * sales_order_items table. This is order-document loading, not catalog
     * resolution -- nothing here knows which master list the rows came from.
     */
    protected function loadOrderRows(int $orderId): array
    {
        $order = SalesOrder::with('salesOrderItems.itemBreakdowns')->findOrFail($orderId);

        return $order->salesOrderItems->map(fn ($line) => [
            'id' => $line->id,
            'item_id' => $line->item_id,
            'item' => $line->item ?? '',
            'description' => $line->description ?? '',
            'quantity' => (float) $line->qty,
            'unit_cost_display' => $this->formatMoney((float) $line->unit_cost),
            'unit_cost' => (float) $line->unit_cost,
            'subtotal' => (float) $line->amount,
            'breakdowns' => $line->itemBreakdowns->map(fn ($breakdown) => [
                'id' => $breakdown->id,
                'description' => $breakdown->description ?? '',
                'qty' => $breakdown->qty,
            ])->all(),
        ])->all();
    }
}
