<?php
namespace App\Livewire\Outflows\OutflowComponents;

use App\Models\TaxCode;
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
        $this->total_lewt = 0;
        $this->ewt_amount = 0;
        $total_vat_ex = $this->total_vat_ex;
        $atc_code = $this->selected_atc;

        if (!$atc_code || $total_vat_ex <= 0) return;

        $tax_code = TaxCode::find($atc_code);
        if (!$tax_code) return;

        $this->ewt_amount = $total_vat_ex * $tax_code->decimal_rate;
        $this->total_lewt = $this->total_vat_inc - $this->total_less_adjustment - $this->ewt_amount;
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

        return view('livewire.outflows.outflow-components.vat-breakdown-input', [
            'taxCodeOptions' => $taxCodeOptions,
        ]);
    }
}