<?php
namespace App\Livewire\Inflows\InflowComponents;

use App\Models\Inflows\Invoice;
use App\Models\TaxCode;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;

class InflowVatBreakdown extends Component
{
    public $invoice_id;
    public $items = [];
    public $selected_atc = null;
    public $total_vat_inc = 0;
    public $net_total_vat_inc = 0;
    public $vat_sales = 0;
    public $vat_zero_rated = 0;
    public $vat_exempt = 0;
    public $non_vat = 0;
    public $vat = 0;
    public $vat_rate = 0.12; // default 12%
    public $total_vat_ex = 0;

    public $ewt_amount = 0;

    public $total_lewt = 0;

    // Discount fields
    public $discount_type = 'amount'; // percent | amount
    public $discount_value = 0;        // raw numeric value
    public $discount_amount = 0;       // computed peso value
    public $discount_total_vat_inc = 0; // total after discount

    public function mount($invoice_id = null, $selected_atc = null, $discount_type = 'amount', $discount_value = 0)
    {
        $this->invoice_id = $invoice_id;
        if ($invoice_id) {
            $invoice = Invoice::with('discounts')->find($invoice_id);
            $discount = $invoice->discounts->first();
            $this->discount_type = $discount_type ?? $discount?->type;
            $this->discount_value = $discount_value ?? $discount?->amount;
        } else if ($discount_type && $discount_value) {
            $this->discount_type = $discount_type;
            $this->discount_value = $this->parseMoney($discount_value);
        }
        $this->selected_atc     = $selected_atc;

    }

    private function parseMoney($value)
    {
        // Remove commas and convert to float
        return $value ? floatval(str_replace(',', '', $value)) : null;
    }

    /**
     * DISCOUNT METHODS START
     */

    protected function computeDiscount()
    {
        if ($this->discount_type === 'percent') {
            $percent = min(100, max(0, floatval($this->discount_value)));
            $this->discount_amount = ($percent / 100) * $this->total_vat_inc;
            $this->discount_total_vat_inc = $this->total_vat_inc - $this->discount_amount; // Convert to total after discount
        } else {
            // Waterfall discount logic for 'amount' type
            $amount = floatval($this->parseMoney($this->discount_value));
            $this->discount_value = $amount; // Ensure discount_value is numeric
            $this->discount_amount = min($amount, $this->total_vat_inc);
            // discount_total_vat_inc will be computed in recalculateBreakdown
        }
    }

    public function updatedDiscountValue()
    {
        $this->computeDiscount();
        $this->recalculateBreakdown($this->items);
        $this->computeNetTotalVatInc();
    }

    public function updatedDiscountType()
    {
        $this->discount_value = 0;
        $this->discount_amount = 0;
        $this->computeDiscount();
        $this->recalculateBreakdown($this->items);
        $this->computeNetTotalVatInc();
    }

    protected function getDiscountRatio(): float
    {
        if ($this->discount_type !== 'percent') return 1;

        $percent = min(100, max(0, floatval($this->discount_value)));

        return (100 - $percent) / 100;
    }

    /**
     * DISCOUNT METHODS END
     */


    #[On('vat-item-updated')]
    public function recalculateBreakdown($items)
    {
        $this->items = $items;
        // Reset all fields
        $this->vat_sales = 0;
        $this->vat_zero_rated = 0;
        $this->vat_exempt = 0;
        $this->non_vat = 0;
        $this->vat = 0;

        // For percent, use ratio; for amount, use waterfall
        if ($this->discount_type === 'percent') {
            $ratio = $this->getDiscountRatio();
            foreach ($items as $item) {
                $amount = $this->parseMoney($item['quantity']) * $this->parseMoney($item['unit_cost']);
                // $amount = $this->parseMoney($item['totals'] ?? 0);
                $type = $item['vat_type'] ?? null;

                if (!$type || $amount <= 0) continue;
                $amount = $amount * $ratio;

                switch ($type) {
                    case 'VATable':
                        $vat_base = $amount / (1 + $this->vat_rate);
                        $vat_amount = $vat_base * $this->vat_rate;
                        $this->vat_sales += $vat_base;
                        $this->vat += $vat_amount;
                        break;
                    case 'VAT Zero_Rated':
                        $this->vat_zero_rated += $amount;
                        break;
                    case 'VAT Exempt':
                        $this->vat_exempt += $amount;
                        break;
                    case 'NVS':
                        $this->non_vat += $amount;
                        break;
                }
            }
        } else {
            // Waterfall discount for 'amount' type
            // 1. Gather all items by vat_type in order
            $vat_types = [
                'VATable' => [],
                'VAT Zero_Rated' => [],
                'VAT Exempt' => [],
                'NVS' => [],
            ];
            foreach ($items as $idx => $item) {
                $type = $item['vat_type'] ?? null;
                if ($type && isset($vat_types[$type])) {
                    $vat_types[$type][] = $idx;
                }
            }

            // 2. Prepare a copy of item amounts
            $item_amounts = [];
            foreach ($items as $idx => $item) {
                $item_amounts[$idx] = $this->parseMoney($item['quantity']) * $this->parseMoney($item['unit_cost']);
                // $item_amounts[$idx] = $this->parseMoney($item['totals'] ?? 0);
            }

            $remaining_discount = $this->discount_amount;

            // 3. Apply discount in order
            foreach ([
                'VATable',
                'VAT Zero_Rated',
                'VAT Exempt',
                'NVS',
            ] as $type) {
                foreach ($vat_types[$type] as $idx) {
                    if ($remaining_discount <= 0) break 2;
                    $amt = $item_amounts[$idx];
                    if ($amt <= 0) continue;
                    $deduct = min($amt, $remaining_discount);
                    $item_amounts[$idx] -= $deduct;
                    $remaining_discount -= $deduct;
                }
            }

            // 4. Recompute breakdown using discounted item_amounts
            foreach ($items as $idx => $item) {
                $amount = $item_amounts[$idx];
                $type = $item['vat_type'] ?? null;
                if (!$type || $amount <= 0) continue;
                switch ($type) {
                    case 'VATable':
                        $vat_base = $amount / (1 + $this->vat_rate);
                        $vat_amount = $vat_base * $this->vat_rate;
                        $this->vat_sales += $vat_base;
                        $this->vat += $vat_amount;
                        break;
                    case 'VAT Zero_Rated':
                        $this->vat_zero_rated += $amount;
                        break;
                    case 'VAT Exempt':
                        $this->vat_exempt += $amount;
                        break;
                    case 'NVS':
                        $this->non_vat += $amount;
                        break;
                }
            }
            // Set discount_total_vat_inc for display (total after discount)
            $this->discount_total_vat_inc = array_sum($item_amounts);
        }
        $this->computeTotalVatEx();
    }

    #[On('compute_total_inc')]
    public function computeTotalVatInc($items)
    {
        $this->total_vat_inc = 0;
        foreach ($items as $item) {
            $amount = $this->parseMoney($item['quantity']) * $this->parseMoney($item['unit_cost']);
            // $amount = $this->parseMoney($item['totals'] ?? 0);
            if ($amount <= 0) continue;
            $this->total_vat_inc += $amount;
        }
        $this->computeDiscount();
        $this->computeNetTotalVatInc();
        // $this->computeTotalEwt();
    }

    #[On('compute_sales')]
    public function computeTotalVatEx()
    {
        $this->total_vat_ex = 0;
        $this->total_vat_ex = $this->vat_sales + $this->vat_zero_rated + $this->vat_exempt + $this->non_vat;
        $this->computeTotalEwt();
    }

    public function computeNetTotalVatInc()
    {
        $this->net_total_vat_inc = max(0, $this->total_vat_inc - $this->discount_amount);
        $this->computeTotalEwt();
    }

    #[On('computeTotalEwt')]
    public function computeTotalEwt()
    {
        $this->total_lewt = 0;
        $this->ewt_amount = 0;
        $total_vat_ex = $this->total_vat_ex;
        $atc_code = $this->selected_atc;

        if (!$atc_code || $total_vat_ex <= 0) return;

        $tax_code = TaxCode::find($atc_code);
        if (!$tax_code) return;

        $this->ewt_amount = $total_vat_ex * $tax_code->decimal_rate;
        $this->total_lewt = $this->net_total_vat_inc - $this->ewt_amount;
    }

    #[On('taskSelectChanged')]
    public function onAtcSelected(array $payload)
    {
        if (($payload['name'] ?? null) !== 'tax_code_id') return;
        $this->selected_atc = $payload['value'] ?: null;
        $this->computeTotalEwt();
    }

    public function render()
    {
        $taxCodeOptions = TaxCode::orderBy('code')
            ->get()
            ->mapWithKeys(fn($t) => [$t->id => $t->code . ' :' . $t->rate . ''])
            ->toArray();

        return view('livewire.inflows.inflow-components.inflow-vat-breakdown', [
            'taxCodeOptions' => $taxCodeOptions,
        ]);
    }
}
