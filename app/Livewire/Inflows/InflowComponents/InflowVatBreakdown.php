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

    #[On('discount-updated')]
    public function setDiscountAmount($items)
    {
        $this->discount_amount = 0;
        foreach ($items as $item) {
            if (isset($item['discounts'])) {
                $discounts = $item['discounts'];
                $discountAmount = array_sum(array_column($discounts, 'discount_amount'));
            }
            $this->discount_amount += $discountAmount ?? 0;
        }
        // $this->discount_amount = $this->parseMoney();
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

        foreach ($items as $item) {
            $amount = $this->parseMoney($item['quantity']) * $this->parseMoney($item['unit_cost']);
            // $amount = $this->parseMoney($item['totals'] ?? 0);
            $type = $item['vat_type'] ?? null;

            if (!$type || $amount <= 0) continue;
            
            $itemDiscount = 0;
            if (isset($item['discounts'])) {
                $itemDiscount = array_sum(array_column($item['discounts'], 'discount_amount'));
            }
            $amount -= $itemDiscount;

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
        // $this->computeDiscount();
        $this->discount_total_vat_inc = $this->total_vat_inc - $this->discount_amount;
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
