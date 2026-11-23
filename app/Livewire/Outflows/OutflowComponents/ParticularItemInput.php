<?php
namespace App\Livewire\Outflows\OutflowComponents;

use App\Models\Outflows\PaymentRequest;
use App\Models\TaxCode;
use Livewire\Component;
use Livewire\Attributes\On;

class ParticularItemInput extends Component
{
    public $total = 0;

    public $payment_request_id;

    public $form_type;
    public array $taxCodeOptions = [];
    public $defaultTaxCodeId = null;

    #[\Livewire\Attributes\Locked]
    public int $lastValidCount = 0;

    public int $taskSelectRefreshKey = 0;

    protected array $itemRelations = [
        \App\Models\Outflows\CashVoucher::class => 'cashItems',
        \App\Models\Outflows\CheckVoucher::class => 'checkItems',
        \App\Models\Outflows\PettyCashVoucher::class => 'pettyCashItems',
        \App\Models\Outflows\TelexVoucher::class => 'telexItems',
        \App\Models\Outflows\Voucher::class => 'voucherItems',
        //.. Add more
    ];

    public function mount(
        $form_type,
        $payment_request_id = null,
        $voucher_id = null,
        $modelClass = null
    )
    {
        $this->form_type = $form_type;
        $this->payment_request_id = $payment_request_id;
        $this->taxCodeOptions = TaxCode::orderBy('code')
            ->get()
            ->mapWithKeys(fn ($taxCode) => [$taxCode->id => $taxCode->atc_entry])
            ->toArray();
        if ($cv_item_group = old('cv_item_group')) {

            // Edit Portion
            if ($voucher_id && $modelClass) {
                $this->loadItemData(
                    voucher_id: $voucher_id,
                    modelClass: $modelClass,
                    oldItems: $cv_item_group,
                );
            } else {
                $this->itemArray = $cv_item_group;
                $this->calculateTotals();
            }
            $this->dispatchBreakdownEvent();
            $this->lastValidCount = count($this->itemArray);
            return;
        }
        else if ($voucher_id && $modelClass) {
            $this->loadItemData(voucher_id: $voucher_id, modelClass: $modelClass);
        }
        else if ($payment_request_id) {
            $this->autoFillInputs($payment_request_id);
        }

        if (!empty($this->itemArray)) {
            $this->dispatchBreakdownEvent();
        }

        // Initialize valid count tracker
        $this->lastValidCount = count($this->itemArray);
    }

    public function loadItemData($voucher_id, $modelClass, $oldItems = null)
    {
        if (class_exists($modelClass)) {
            $voucher = $modelClass::findOrFail($voucher_id);

            $relation = $this->itemRelations[$modelClass] ?? null;

            $this->defaultTaxCodeId = $voucher->tax_code_id;
            if ($relation && method_exists($voucher, $relation)) {
                $itemsFromDB = $voucher->$relation()->get();
            }


            if ($oldItems == null) {
                $this->itemArray = $itemsFromDB->map(function ($item) use ($voucher) {
                    return [
                        'particular_id' => $item->id,
                        'particular_item' => $item->name,
                        'vat_type' => $item->vat_type,
                        'particular_amt' => $item->amt,
                        'tax_code_id' => $item->tax_code_id ?? $voucher->tax_code_id,
                    ];
                })->toArray();
            }
            else if ($oldItems !== null) {
                $this->itemArray = collect($oldItems)->map(function ($oldItem, $index) use ($itemsFromDB) {
                    $fallback = $itemsFromDB->firstWhere('id', $oldItem['particular_id']);
                    return [
                        'particular_id' => $oldItem['particular_id'] ?? ($fallback->id ?? null),
                        'particular_item' => $oldItem['particular_item'] ?? ($fallback->name ?? ''),
                        'vat_type' => $oldItem['vat_type'] ?? ($fallback->vat_type ?? ''),
                        'particular_amt' => $oldItem['particular_amt'] ?? ($fallback->amt ?? null),
                        'tax_code_id' => $oldItem['tax_code_id'] ?? ($fallback->tax_code_id ?? $this->defaultTaxCodeId),
                    ];
                })->toArray();
            }
            $this->calculateTotals();
        }
    }

    public function autoFillInputs($payment_request_id)
    {
        $payment_request = PaymentRequest::with('paymentRequestItems')
            ->findOrFail($payment_request_id);
        $this->defaultTaxCodeId = $payment_request->tax_code_id;

        switch ($payment_request->type) {
            case 'ca':
                $itemsFromDB = $payment_request->cashAdvance?->cashAdvanceBudgetItems ?? [];
                if (count($itemsFromDB) > 0) {
                    $itemsFromDB = $payment_request->cashAdvance->cashAdvanceBudgetItems;
                    $this->itemArray = $itemsFromDB->map(function ($item) use($payment_request) {
                        return [
                            'particular_id' => $item->id,
                            'particular_item' => $item->budget_item,
                            'vat_type' => '',
                            'particular_amt' => $item->budget_amt,
                            'tax_code_id' => $this->defaultTaxCodeId,
                        ];
                    })->toArray();

                    $this->calculateTotals();
                }
                else {

                    $budget_item = $payment_request->cashAdvance?->purpose;
                    $budget_amount = $payment_request->cashAdvance?->budget_amt;

                    $this->itemArray = [
                        [
                            'particular_id' => null,
                            'particular_item' => $budget_item,
                            'vat_type' => '',
                            'particular_amt' => $budget_amount,
                            'tax_code_id' => $this->defaultTaxCodeId,
                        ]
                    ];
                }
                $this->calculateTotals();
                break;
            case 'pca':
                $itemsFromDB = $payment_request->projectCashAdvance?->projectBudgetItems ?? [];
                if (count($itemsFromDB) > 0) {
                    $itemsFromDB = $payment_request->projectCashAdvance->projectBudgetItems;
                    $this->itemArray = $itemsFromDB->map(function ($item) use($payment_request) {
                        return [
                            'particular_id' => $item->id,
                            'particular_item' => $item->budget_item,
                            'vat_type' => '',
                            'particular_amt' => $item->budget_amt,
                            'tax_code_id' => $this->defaultTaxCodeId,
                        ];
                    })->toArray();

                    $this->calculateTotals();
                }
                else {

                    $budget_item = $payment_request->projectCashAdvance?->purpose;
                    $budget_amount = $payment_request->projectCashAdvance?->budget_amt;

                    $this->itemArray = [
                        [
                            'particular_id' => null,
                            'particular_item' => $budget_item,
                            'vat_type' => '',
                            'particular_amt' => $budget_amount,
                            'tax_code_id' => $this->defaultTaxCodeId,
                        ]
                    ];
                }
                $this->calculateTotals();
                break;
            default:
                $itemsFromDB = $payment_request->paymentRequestItems;
                $this->itemArray = $itemsFromDB->map(function ($item) use($payment_request) {
                    return [
                        'particular_id' => $item->id,
                        'particular_item' => $item->name,
                        'vat_type' => '',
                        'particular_amt' => $item->amt,
                        'tax_code_id' => $this->defaultTaxCodeId,
                    ];
                })->toArray();

                $this->calculateTotals();
                break;
        }
    }

    public array $itemArray = [[
        'particular_id' => null,
        'particular_item' => '',
        'vat_type' => '',
        'particular_amt' => null,
        'tax_code_id' => null,
    ]];


    public function addrowDefault()
    {
        // $this->resetValidation();
        $this->itemArray[] = [
            'particular_id' => null,
            'particular_item' => '',
            'vat_type' => '',
            'particular_amt' => null,
            'tax_code_id' => $this->defaultTaxCodeId,
        ];
        $this->taskSelectRefreshKey++;
        $this->lastValidCount = count($this->itemArray);
    }

    #[On('dispatchBreakdownEvent')]
    public function dispatchBreakdownEvent()
    {
        $this->dispatch('vat-item-updated', items: $this->itemArray);
        $this->dispatch('compute_total_inc', items: $this->itemArray);
    }

    public function removeItem($index)
    {
        unset($this->itemArray[$index]);
        $this->itemArray = array_values($this->itemArray);
        $this->taskSelectRefreshKey++;
        $this->calculateTotals();
        $this->dispatchBreakdownEvent();
        $this->lastValidCount = count($this->itemArray);
    }

    public function updatedItemArray()
    {
        $this->calculateTotals();
        $this->dispatchBreakdownEvent();
    }

    #[On('taskSelectChanged')]
    public function onAtcSelected(array $payload): void
    {
        if (!preg_match('/^cv_item_group\[(\d+)\]\[tax_code_id\]$/', $payload['name'] ?? '', $matches)) {
            return;
        }

        $itemIndex = (int) $matches[1];
        if (!isset($this->itemArray[$itemIndex])) {
            return;
        }

        $this->itemArray[$itemIndex]['tax_code_id'] = $payload['value'] ?: null;
        $this->dispatchBreakdownEvent();
    }

    public function calculateTotals()
    {
        $total = 0;
        foreach ($this->itemArray as $key => $item) {
            $item_amount = floatval(str_replace(',', '', $item['particular_amt']));
            $total += $item_amount;
        }
        $this->total = $total;
    }


    public function render()
    {
        // Sanitize: Remove any items beyond the last valid count
        if ($this->lastValidCount > 0 && count($this->itemArray) > $this->lastValidCount) {
            $this->itemArray = array_slice($this->itemArray, 0, $this->lastValidCount);
        }
        return view('livewire.outflows.outflow-components.particular-item-input');
    }
}
