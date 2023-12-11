<?php

namespace App\Http\Livewire;

use App\Models\TaxCode;
use Livewire\Component;
use Livewire\Attributes\On;

class InvoiceBreakdown extends Component
{
    public $subtotal = 0.00;
    public $vatable = 0.00;
    public $vatz = 0.00;
    public $vatx = 0.00;
    public $subtotalSales = 0.00;
    public $vat = 0.00;
    public $total = 0.00;
    public $tax_code_id;
    public $ewt = 0.00;
    public $project_amt = 0.00;
    public $total_lewt = 0.00;
    public $totalDue = 0.00;

    #[On('item-update')]
    public function updatePostList($value,$type)
    {
        $this->subtotal = $value;
        $this->vatable = 0;
        $this->vatz = 0;
        $this->vatx = 0;
        if($type == "VATable"){
            $this->vatable = $value * (100/112);
            $this->vat = $value * (12/112);
        }
        else if($type == "VAT Zero_Rated"){
            $this->vatz = $value;
        }
        else if ($type == "VAT Exempt"){
            $this->vatx = $value;
        }

        $this->subtotalSales = $this->vatable + $this->vatz + $this->vatx;
        $this->total = $this->subtotalSales;
        $this->project_amt = $this->subtotalSales;
        $this->totalDue = $this->subtotalSales;

    }

    public function atcSelect($index)
    {
        $taxcode = Taxcode::find($index);
        if($taxcode){
            $rate = str_replace('%', '', $taxcode->rate); // Remove the '%' character
            $rateAsDecimal = (float) $rate;
            $this->ewt = $this->subtotalSales * ($rateAsDecimal / 100);

            $this->total_lewt = $this->subtotalSales - $this->ewt;
        }
    }

    public function render()
    {
        $taxcodes = Taxcode::all();
        return view('livewire.invoice-breakdown',
        compact('taxcodes'));
    }
}
