<?php

namespace App\Models\Outflows\Concerns;

use App\Models\TaxCode;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasItemTaxCode
{
    public function taxCode(): BelongsTo
    {
        return $this->belongsTo(TaxCode::class, 'tax_code_id');
    }

    public function getEwtTaxableBaseAttribute(): float
    {
        $amount = max(0, (float) $this->amt);
        $taxableBase = $this->vat_type === 'VATable'
            ? $amount / 1.12
            : $amount;

        return round($taxableBase, 2);
    }

    public function getEwtAmountAttribute(): float
    {
        return round(
            $this->ewt_taxable_base * (float) ($this->taxCode?->decimal_rate ?? 0),
            2
        );
    }
}
