<?php
namespace App\Livewire\Outflows\OutflowComponents;

use App\Models\TaxCode;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\Attributes\On;

class VatBreakdownInput extends Component
{

    public $selected_atc = null;
    public $total_vat_inc = 0;
    public $vat_sales = 0;
    public $vat_zero_rated = 0;
    public $vat_exempt = 0;
    public $non_vat = 0;
    public $vat = 0;
    public $vat_rate = 0.12; // default 12%
    public $total_vat_ex = 0;

    public $ewt_amount = 0;
    public $total_less_adjustment = 0;

    public $total_lewt = 0;
    public array $items = [];
    public array $ewt_breakdown = [];

    public $isReadonly = false;

    public function mount($selected_atc = null, $isPaymentRequest = false)
    {
        $this->selected_atc = $selected_atc;
        $this->isReadonly = $isPaymentRequest;
    }

    private function parseMoney($value)
    {
        // Remove commas and convert to float
        return $value ? floatval(str_replace(',', '', $value)) : null;
    }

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
        $this->computeTotalLessAdjustment($items);

        foreach ($items as $item) {
            $amount = $this->parseMoney($item['particular_amt'] ?? 0);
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
        $this->computeTotalVatEx();
    }

    #[On('compute_total_inc')]
    public function computeTotalVatInc($items)
    {
        $this->items = $items;
        $this->total_vat_inc = 0;
        foreach ($items as $item) {
            $amount = $this->parseMoney($item['particular_amt'] ?? 0);
            if ($amount <= 0) continue;
            $this->total_vat_inc += $amount;
        }
        $this->computeTotalEwt();
    }

    #[On('compute_sales')]
    public function computeTotalVatEx()
    {
        $this->total_vat_ex = 0;
        $this->total_vat_ex = $this->vat_sales + $this->vat_zero_rated + $this->vat_exempt + $this->non_vat;
        $this->computeTotalEwt();
    }
    public function computeTotalLessAdjustment($items)
    {
        $this->total_less_adjustment = 0;

        foreach ($items as $item) {
            $amount = $this->parseMoney($item['particular_amt'] ?? 0);

            if ($amount < 0) {
                $this->total_less_adjustment += abs($amount);
            }
        }
    }

    #[On('computeTotalEwt')]
    public function computeTotalEwt()
    {
        $this->ewt_amount = 0.0;
        $this->ewt_breakdown = [];

        $taxCodeIds = collect($this->items)
            ->pluck('tax_code_id')
            ->filter()
            ->unique()
            ->values();
        $taxCodes = $this->findTaxCodes($taxCodeIds);

        foreach ($this->items as $index => $item) {
            $amount = $this->parseMoney($item['particular_amt'] ?? 0) ?? 0;
            $taxCode = $taxCodes->get($item['tax_code_id'] ?? null);
            if (!$taxCode || $amount <= 0) {
                continue;
            }

            $taxableBase = round(
                ($item['vat_type'] ?? null) === 'VATable'
                    ? $amount / (1 + $this->vat_rate)
                    : $amount,
                2
            );
            $ewtAmount = round($taxableBase * (float) ($taxCode->decimal_rate ?? 0), 2);
            $this->ewt_amount += $ewtAmount;
            $this->ewt_breakdown[] = [
                'item_name' => $item['particular_item'] ?? 'Item ' . ($index + 1),
                'atc_entry' => $taxCode->atc_entry,
                'taxable_base' => $taxableBase,
                'rate' => $taxCode->rate,
                'amount' => $ewtAmount,
            ];
        }

        $this->total_lewt = round(
            $this->total_vat_inc - $this->total_less_adjustment - $this->ewt_amount,
            2
        );
    }

    protected function findTaxCodes(Collection $taxCodeIds): Collection
    {
        return $taxCodeIds->isEmpty()
            ? collect()
            : TaxCode::whereIn('id', $taxCodeIds)->get()->keyBy('id');
    }

    public function render()
    {
        return view('livewire.outflows.outflow-components.vat-breakdown-input');
    }
}