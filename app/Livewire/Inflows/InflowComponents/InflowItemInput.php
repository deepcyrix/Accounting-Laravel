<?php

namespace App\Livewire\Inflows\InflowComponents;

use App\Models\Inflows\Invoice;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\ServiceItem;
use App\Models\Inflows\ContractTerm;
use App\Models\TaxCode;

class InflowItemInput extends Component
{
    public string $type           = 'sales';
    public ?int $invoice_id        = null;
    public array $items            = [[
        'item_id'               => '',
        'item_name'             => '',
        'description'           => '',
        'quantity'              => null,
        'unit_cost'             => null,
        'amount'                => null,
        'vat_type'              => '',
        'tax_code_id'           => null,
        'totals'                => 1,
        'percentage'            => null,
        'discounts'             => [],
        'breakdowns'            => [],
        'breakdowns_total'      => 0,
        'breakdowns_validation' => [],
        'errors'                => [],
    ]];
    public ?int  $customer_id      = null;
    public array $total            = [];
    public array $productItems     = [];
    public array $contractTerms    = [];
    public array $taxCodeOptions   = [];
    public array $validationErrors = [];

    #[\Livewire\Attributes\Locked]
    public int $lastValidCount = 0;

    public $projectId = null;
    public int $taskSelectRefreshKey = 0;

    public function mount(
        $customer_id = null,
        $invoice_id = null,
        $order_id = null,
        $type = 'sales',
    )
    {
        $this->type        = $type;
        $this->invoice_id  = $invoice_id;
        $this->customer_id = $customer_id;
        $this->taxCodeOptions = TaxCode::orderBy('code')
            ->get()
            ->mapWithKeys(fn ($taxCode) => [$taxCode->id => $taxCode->code . ' :' . $taxCode->rate])
            ->toArray();

        if ($type === 'sales') {
            $this->loadProductItems();
        } else if ($type === 'services') {
            $this->loadServiceItems();
        }

        if ($item_group = old('item_group')) {

            // Edit Portion
            if ($invoice_id) {
                $this->loadItemData(
                    invoice_id: $invoice_id,
                    oldItems: $item_group,
                );
            } else {
                $this->items = array_map(function ($item) {
                    $item['vat_type'] = $this->normalizeVatType($item['vat_type'] ?? null);

                    return $item;
                }, $item_group);
                $this->calculateTotals();
            }

            return;
        }
        else if ($invoice_id) {
            $this->loadItemData(invoice_id: $invoice_id);
        }
        else if ($order_id) {
            $this->autoFillInputs($order_id, $type);
        }


        $this->calculateTotals();
        $this->dispatchItemsUpdated();
        // Initialize valid count tracker
        $this->lastValidCount = count($this->items);
    }
    protected function dispatchTaskSelectSelections(): void
    {
        foreach ($this->items as $index => $item) {
            if (!empty($item['item_id'])) {
                $this->dispatch('setTaskSelect', "product_select_{$index}", $item['item_id']);
            }
        }
    }
    public function loadItemData($invoice_id = null, $oldItems = null)
    {
        $invoice_id = $invoice_id ?? $this->invoice_id;

        if (!$invoice_id) {
            return;
        }

        $invoice = Invoice::with(
                'invoiceItems',
                'invoiceItems.itemBreakdowns',
                'invoiceItems.contractTerm',
                'invoiceItems.discountItems',
                'project',
            )
            ->findOrFail($invoice_id);
        $itemsFromDB = $invoice->invoiceItems;
        if ($oldItems == null) {

            $this->items = $itemsFromDB->map(function ($item) use ($invoice) {
                $breakdowns = $item->itemBreakdowns;
                $contractTerm = $item->contractTerm;
                $discountItems = $item->discountItems;

                return [
                    'id'         => $item->id,
                    'item_id'    => $item->item_id ?? '',
                    'item_name'  => $item->item ?? '',
                    'description'=> $item->description ?? '',
                    'quantity'   => floatval($item->qty ?? 1),
                    'unit_cost'  => floatval($item->unit_cost ?? 0),
                    'amount'     => $this->type === 'progress_billing' ? floatval($invoice->project?->amount ?? 0) : null,
                    'vat_type'   => $this->normalizeVatType($item->vat_type),
                    'tax_code_id' => $item->tax_code_id ?? null,
                    'totals'     => floatval($item->quantity ?? 1) * floatval($item->unit_cost ?? 0),
                    'percentage' => $contractTerm->id ?? null,
                    'discounts'  => $discountItems ? $discountItems->map(function ($discount) {
                        return [
                            'discount_name' => $discount->document_type ?? '',
                            'discount_type' => $discount->type ?? '',
                            'discount_amount' => floatval($discount->amount ?? 0),
                            'discount_value' => floatval($discount->value ?? 0),
                        ];
                    })->toArray() : [],
                    'breakdowns' => $breakdowns ? $breakdowns->map(function ($breakdown) {
                        return [
                            'description' => $breakdown->description,
                            'quantity'    => $breakdown->qty ?? '',
                            'errors'      => [],
                        ];
                    })->toArray() : [],
                ];
            })->toArray();
            $this->dispatchTaskSelectSelections();
        } else if ($oldItems !== null) {

            $this->items = $itemsFromDB->map(function ($item, $index) use ($oldItems, $invoice) {
                $breakdowns = $item->itemBreakdowns;
                $contractTerm = $item->contractTerm;

                return [
                    'id'         => $item->id ?? '',
                    'item_id'    => $oldItems['item_id'] ?? $item->item_id ?? '',
                    'item_name'  => $oldItems['item_name'] ?? $item->item ?? '',
                    'description'=> $oldItems['description'] ?? $item->description ?? '',
                    'quantity'   => $oldItems['quantity'] ?? floatval($item->qty ?? 1),
                    'unit_cost'  => $oldItems['unit_cost'] ??floatval($item->unit_cost ?? 0),
                    'amount'     => $this->type === 'progress_billing' ? floatval($invoice->project?->amount ?? 0) : null,
                    'vat_type'   => $this->normalizeVatType($oldItems['vat_type'] ?? $item->vat_type),
                    'tax_code_id' => $oldItems[$index]['tax_code_id'] ?? $item->tax_code_id ?? null,
                    'totals'     => $oldItems['totals'] ?? floatval($item->quantity ?? 1) * floatval($item->unit_cost ?? 0),
                    'percentage' => $contractTerm->id ?? null,
                    'discounts'  => $oldItems['discounts'] ?? [],
                    'breakdowns' => isset($oldItems['breakdowns'])
                        ? $oldItems['breakdowns']
                        : ($breakdowns
                            ? $breakdowns->map(function ($breakdown) {
                                return [
                                    'description' => $breakdown->description,
                                    'quantity'    => $breakdown->qty ?? '',
                                    'errors'      => [],
                                ];
                            })->toArray()
                            : []
                        ),
                ];
            })->toArray();
        }
    }

    private function normalizeVatType(mixed $vatType): string
    {
        return match ($vatType) {
            'Non-VAT' => 'NVS',
            null => '',
            default => (string) $vatType,
        };
    }

    protected function autoFillInputs($order_id, $type = 'sales')
    {
        // if (!$this->customer_id) return;

        $order = SalesOrder::with('salesOrderItems')
                ->findOrFail($order_id);
        $itemsFromDB = $order->salesOrderItems;

        $this->items = $itemsFromDB->map(function ($item) use($order, $type) {
            if ($type === 'sales') {
                $dataItem = ProductItem::find($item->item_id);
                $breakdowns = $dataItem ? $dataItem->breakdowns : null;
            } else {
                $dataItem = ServiceItem::find($item->item_id);
                $breakdowns = $dataItem ? $dataItem->breakdowns : null;
            }

            return [
                'id'         => null,
                'item_id'    => $item->item_id ?? '',
                'item_name'  => $item->item ?? '',
                'description'=> $item->description ?? '',
                'quantity'   => floatval($item->qty ?? 1),
                'unit_cost'  => floatval($item->unit_cost ?? 0),
                'vat_type'   => $this->normalizeVatType($dataItem?->vat_type),
                'tax_code_id' => null,
                'totals'     => floatval($item->quantity ?? 1) * floatval($item->unit_cost ?? 0),
                'discounts'  => [],
                'breakdowns' => $breakdowns ? $breakdowns->map(function ($breakdown) {
                    return [
                        'description' => $breakdown->description,
                        'quantity'    => $breakdown->qty ?? '',
                        'errors'      => [],
                    ];
                })->toArray() : [],
            ];
        })->toArray();

        $this->calculateTotals();
        $this->dispatchItemsUpdated();
    }

    protected function loadProductItems($projectId = null): void
    {
        if ($projectId) {
            $this->productItems = ProductItem::organizationWide()
                ->where('project_id', $projectId)
                ->get()
                ->unique('name')
                ->pluck('name', 'id')
                ->toArray();
        } else {
            $this->productItems = ProductItem::organizationWide()
                ->get()
                ->unique('name')
                ->pluck('name', 'id')
                ->toArray();
        }
    }

    protected function loadServiceItems($projectId = null): void
    {
        if ($projectId) {
            $this->productItems = ServiceItem::organizationWide()
                ->where('project_id', $projectId)
                ->get()
                ->unique('name')
                ->pluck('name', 'id')
                ->toArray();
        } else if ($projectId === null) {
            $this->productItems = ServiceItem::organizationWide()
                ->whereNull('project_id')
                ->get()
                ->unique('name')
                ->pluck('name', 'id')
                ->toArray();
        }
    }

    #[On('selected-project')]
    public function loadContractTerms($projectId = null): void
    {
        $this->projectId = $projectId;
        if (!$projectId) {
            $this->contractTerms = [];
            return;
        }

        $this->loadServiceItems($projectId);
        $terms = ContractTerm::where('project_id', $projectId)
            ->get()
            ->mapWithKeys(fn($term) => [
                $term->id => [
                    'name' => $term->term ?? '',
                    'percentage' => $term->percentage ?? 0,
                    'amount' => $term->amount ?? 0,
                    'invoice_id' => $term->invoice_id,
                ]
            ])
            ->toArray();

        $this->contractTerms = $terms;
        $this->taskSelectRefreshKey++;
    }

    protected function newItemTemplate(): array
    {
        return [
            'id'                    => null,
            'item_id'               => '',
            'item_name'             => '',
            'description'           => '',
            'quantity'              => 1,
            'unit_cost'             => 0,
            'amount'                => null,
            'vat_type'              => '',
            'tax_code_id'           => null,
            'totals'                => 1,
            'percentage'            => null,
            'discounts'             => [],
            'breakdowns'            => [],
            'breakdowns_total'      => 0,
            'breakdowns_validation' => [],
            'errors'                => [],
        ];
    }

    /**
     * FOR SALES INVOICE SELECT ITEM
     */
    public function selectProductItem(int $index, $productId): void
    {
        if (!$productId || !isset($this->items[$index])) {
            return;
        }

        $serviceItem = ProductItem::with('breakdowns')->find($productId);

        if (!$serviceItem) {
            return;
        }

        $this->items[$index]['item_id']    = $productId;
        $this->items[$index]['item_name']  = $serviceItem->name ?? '';
        $this->items[$index]['description']= $serviceItem->description ?? '';
        $this->items[$index]['vat_type']   = $this->normalizeVatType($serviceItem->vat_type);
        $this->items[$index]['quantity']   = floatval($serviceItem->duration ?? 1);
        $this->items[$index]['unit_cost']  = floatval(
            $serviceItem->amount
            ?? 0
        );
        $this->items[$index]['totals'] = $this->items[$index]['quantity'] * $this->items[$index]['unit_cost'];

        $this->items[$index]['discounts'] = [];
        $this->items[$index]['errors'] = [];
        unset($this->validationErrors["items.{$index}"]);

        if ($serviceItem->breakdowns && $serviceItem->breakdowns->count() > 0) {
            $this->items[$index]['breakdowns'] = $serviceItem->breakdowns
                ->map(fn($bd) => [
                    'description' => $bd->description ?? '',
                    'quantity'    => $bd->qty ?? '',
                    'errors'      => [],
                ])
                ->toArray();
        } else {
            $this->items[$index]['breakdowns'] = [];
        }

        // $this->validateBreakdowns($index);
        $this->calculateTotals();
        $this->dispatchItemsUpdated();
        // $this->dispatch('input_event');
    }

    /**
     * FOR SERVICE INVOICE SELECT ITEM
     */
    public function selectServiceItem(int $index, $serviceId): void
    {
        if (!$serviceId || !isset($this->items[$index])) {
            return;
        }

        $serviceItem = ServiceItem::with('breakdowns')->find($serviceId);

        if (!$serviceItem) {
            return;
        }

        $this->items[$index]['item_id']    = $serviceId;
        $this->items[$index]['item_name']  = $serviceItem->name ?? '';
        $this->items[$index]['description']= $serviceItem->description ?? '';
        $this->items[$index]['vat_type']   = $this->normalizeVatType($serviceItem->vat_type);
        $this->items[$index]['quantity']   = floatval($serviceItem->duration ?? 1);
        $this->items[$index]['unit_cost']  = floatval(
            $serviceItem->amount
            ?? 0
        );
        $this->items[$index]['totals'] = $this->items[$index]['quantity'] * $this->items[$index]['unit_cost'];

        $this->items[$index]['errors'] = [];
        unset($this->validationErrors["items.{$index}"]);

        if ($serviceItem->breakdowns && $serviceItem->breakdowns->count() > 0) {
            $this->items[$index]['breakdowns'] = $serviceItem->breakdowns
                ->map(fn($bd) => [
                    'description' => $bd->description ?? '',
                    'quantity'    => $bd->qty ?? '',
                    'errors'      => [],
                ])
                ->toArray();
        } else {
            $this->items[$index]['breakdowns'] = [];
        }

        // $this->validateBreakdowns($index);
        $this->calculateTotals();
        $this->dispatchItemsUpdated();
        // $this->dispatch('input_event');
    }

    /**
     * FOR PROGRESS BILLING SELECT ITEM START
     */
    public function selectProgressBillingItem(int $index, $itemId): void
    {
        if (!$itemId || !isset($this->items[$index])) {
            return;
        }

        $dataItem = ServiceItem::with('project')->find($itemId);
        if (!$dataItem) {
            return;
        }

        $this->items[$index]['item_id']    = $itemId;
        $this->items[$index]['item_name']  = $dataItem->name ?? '';
        $this->items[$index]['description']= $dataItem->description ?? '';
        $this->items[$index]['vat_type']   = $this->normalizeVatType($dataItem->vat_type);
        // $this->items[$index]['quantity']   = floatval($dataItem->duration ?? 1);
        $this->items[$index]['quantity']   = 1; // Service dataItem
        $this->items[$index]['amount']  = floatval(
            $dataItem->project?->amount
            ?? 0
        );

        $this->items[$index]['errors'] = [];
        unset($this->validationErrors["items.{$index}"]);

        if ($dataItem->breakdowns && $dataItem->breakdowns->count() > 0) {
            $this->items[$index]['breakdowns'] = $dataItem->breakdowns
                ->map(fn($bd) => [
                    'description' => $bd->description ?? '',
                    'quantity'    => $bd->qty ?? '',
                    'errors'      => [],
                ])
                ->toArray();
        } else {
            $this->items[$index]['breakdowns'] = [];
        }
    }

    public function selectContractTerm(int $index, $termId): void
    {
        if (!$termId || !isset($this->items[$index])) {
            return;
        }

        // Check for duplicate percentages across all items
        $selectedPercentages = collect($this->items)
            ->pluck('percentage')
            ->filter(fn($p) => $p !== null && $p !== '')
            ->toArray();

        if (in_array($termId, $selectedPercentages)) {
            $this->dispatch('toast', message: 'This contract term is already selected in another row.', type: 'warning');
            $this->items[$index]['percentage'] = null;
            $this->items[$index]['unit_cost'] = 0;
            return;
        }

        // Fetch the term amount
        $term = ContractTerm::find($termId);
        if (!$term) {
            return;
        }

        $this->items[$index]['percentage'] = $termId;
        $this->items[$index]['unit_cost'] = floatval($term->amount ?? 0);
        $this->items[$index]['totals'] = $this->items[$index]['quantity'] * $this->items[$index]['unit_cost'];

        $this->calculateTotals();
        $this->dispatchItemsUpdated();
        $this->dispatch('input_event');
    }

    /**
     * FOR PROGRESS BILLING END
     */

    public function addItem(): void
    {
        $this->items[] = $this->newItemTemplate();
        $this->lastValidCount = count($this->items);
        $this->taskSelectRefreshKey++;
        $this->calculateTotals();
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
        $this->taskSelectRefreshKey++;
        $this->calculateTotals();
        $this->dispatchItemsUpdated();
        $this->lastValidCount = count($this->items);
    }

    public function removeItemDiscounts(int $itemIndex): void
    {
        if (!isset($this->items[$itemIndex])) {
            return;
        }

        $this->items[$itemIndex]['discounts'] = [];
        $this->calculateTotals();
        $this->dispatchItemsUpdated();
    }

    public function addBreakdown(int $itemIndex): void
    {
        $this->items[$itemIndex]['breakdowns'][] = [
            'description' => '',
            'quantity'    => '',
            'errors'      => [],
        ];
        $this->validateBreakdowns($itemIndex);
        $this->dispatchItemsUpdated();
    }

    public function removeBreakdown(int $itemIndex, int $breakdownIndex): void
    {
        unset($this->items[$itemIndex]['breakdowns'][$breakdownIndex]);
        $this->items[$itemIndex]['breakdowns'] = array_values(
            $this->items[$itemIndex]['breakdowns']
        );
        $this->lastValidCount = count($this->items);
        $this->validateBreakdowns($itemIndex);
        $this->calculateTotals();
        $this->dispatchItemsUpdated();
    }

    public function updatedItems()
    {
        $this->calculateTotals();
        $this->dispatchItemsUpdated();
    }

    #[On('taskSelectChanged')]
    public function onAtcSelected(array $payload): void
    {
        if (!preg_match('/^item_group\[(\d+)\]\[tax_code_id\]$/', $payload['name'] ?? '', $matches)) {
            return;
        }

        $itemIndex = (int) $matches[1];
        if (!isset($this->items[$itemIndex])) {
            return;
        }

        $this->items[$itemIndex]['tax_code_id'] = $payload['value'] ?: null;
        $this->dispatchItemsUpdated();
    }

    public function validateBreakdowns(int $itemIndex): void
    {
        $total = 0;
        foreach ($this->items[$itemIndex]['breakdowns'] as $bd) {
            $total += floatval(str_replace(',', '', $bd['quantity'] ?? 0));
        }
        $this->items[$itemIndex]['breakdowns_total']      = $total;
        $this->items[$itemIndex]['breakdowns_validation'] = [];
    }

    protected function calculateTotals(): void
    {
        foreach ($this->items as $index => $item) {
            $qty      = floatval(str_replace(',', '', $item['quantity'] ?? 1));
            $cost     = floatval(str_replace(',', '', $item['unit_cost'] ?? 0));
            $subtotal = $qty * $cost;

            $discountTotal = 0;
            if (isset($item['discounts'])) {
                $discountTotal = array_sum(array_column($item['discounts'], 'discount_amount'));
            }

            $this->total[$index] = $subtotal - $discountTotal;
        }
        $this->dispatch('discount-updated', items: $this->items);
    }

    #[On('dispatchItemsUpdatedEvent')]
    public function dispatchItemsUpdated(): void
    {
        $this->dispatch('vat-item-updated', items: $this->items);
        $this->dispatch('compute_total_inc', items: $this->items);
        $this->dispatch('subtotal_item', items: $this->items);
    }

    #[On('saveItemDiscounts')]
    public function saveItemDiscounts(int $itemIndex, array $discounts): void
    {
        if (!isset($this->items[$itemIndex])) {
            return;
        }

        $this->items[$itemIndex]['discounts'] = $discounts;
        $this->calculateTotals();
        $this->dispatchItemsUpdated();
    }

    #[On('validate-form')]
    public function validateForm($status): void
    {
        $isValid = true;
        $errors  = [];

        foreach ($this->items as $index => $item) {
            $itemErrors = [];

            if (empty($item['item_name']) && empty($item['item_id'])) {
                $isValid                 = false;
                $itemErrors['item_name'] = 'Item is required';
            }

            if (empty($item['description'])) {
                $isValid                   = false;
                $itemErrors['description'] = 'Description is required';
            }

            if (empty($item['vat_type'])) {
                $isValid                = false;
                $itemErrors['vat_type'] = 'VAT Type is required';
            }

            if (floatval(str_replace(',', '', $item['quantity'] ?? 0)) <= 0) {
                $isValid                = false;
                $itemErrors['quantity'] = 'Valid quantity is required';
            }

            if (floatval(str_replace(',', '', $item['unit_cost'] ?? 0)) <= 0) {
                $isValid                 = false;
                $itemErrors['unit_cost'] = 'Valid amount is required';
            }

            if (!empty($itemErrors)) {
                $errors["items.{$index}"] = $itemErrors;
            }
        }

        $this->validationErrors = $errors;
        $this->dispatch('form-validated', isValid: $isValid, errors: $errors);
    }

    public function render()
    {
        // Sanitize: Remove any items beyond the last valid count
        if ($this->lastValidCount > 0 && count($this->items) > $this->lastValidCount) {
            $this->items = array_slice($this->items, 0, $this->lastValidCount);
        }

        return view('livewire.inflows.inflow-components.inflow-item-input');
    }
}
