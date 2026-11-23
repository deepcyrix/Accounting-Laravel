<?php

namespace App\Livewire\Outflows\OutflowComponents;

use Livewire\Component;

class VatBreakdownOutput extends Component
{
    public $total_vat_inc;

    public $vat_sales;

    public $vat_zero_rated;

    public $vat_exempt;

    public $non_vat;

    public $total_vat_ex;

    public $vat;

    public $less_adjustment;

    public $ewt_amount;

    public $total_lewt;

    public $atc_entry;

    public array $ewt_breakdown = [];

    public function mount(
        $total_vat_inc = 0,
        $vat_sales = 0,
        $vat_zero_rated = 0,
        $vat_exempt = 0,
        $non_vat = 0,
        $total_vat_ex = 0,
        $vat = 0,
        $less_adjustment = 0,
        $ewt_amount = 0,
        $total_lewt = 0,
        $atc_entry = null,
        $ewt_breakdown = []
    ) {
        $this->total_vat_inc = $total_vat_inc;
        $this->vat_sales = $vat_sales;
        $this->vat_zero_rated = $vat_zero_rated;
        $this->vat_exempt = $vat_exempt;
        $this->non_vat = $non_vat;
        $this->total_vat_ex = $total_vat_ex;
        $this->vat = $vat;
        $this->less_adjustment = $less_adjustment;
        $this->ewt_amount = $ewt_amount;
        $this->total_lewt = $total_lewt;
        $this->atc_entry = $atc_entry;
        $this->ewt_breakdown = $ewt_breakdown;
    }

    public function render()
    {
        return view('livewire.outflows.outflow-components.vat-breakdown-output');
    }
}
