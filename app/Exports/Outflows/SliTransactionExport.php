<?php

namespace App\Exports\Outflows;

use App\Models\Outflows\SliTransaction;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SliTransactionExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private readonly int $organizationId) {}

    public function query(): Builder
    {
        return SliTransaction::query()
            ->where('organization_id', $this->organizationId)
            ->orderBy('taxable_month')
            ->orderBy('sequence_number');
    }

    public function headings(): array
    {
        return [
            'Taxable Month',
            'Sequence #',
            'Import Entry Number',
            'Assessment/Release Date',
            'Registered Name',
            'Importation Date',
            'Country of Origin',
            'Amount of Total Landed Cost',
            'Amount of Dutiable Value',
            'Amount of Charges Before Release from Customs',
            'Amount of Taxable Imports',
            'Amount of Exempt Imports',
            'Amount of VAT',
            'OR Number',
            'Date of VAT Payment',
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->taxable_month?->format('Y-m-d'),
            $transaction->sequence_number,
            $transaction->import_entry_number,
            $transaction->assessment_release_date?->format('Y-m-d'),
            $transaction->registered_name,
            $transaction->importation_date?->format('Y-m-d'),
            $transaction->country_of_origin,
            $transaction->amount_total_landed_cost,
            $transaction->amount_dutiable_value,
            $transaction->amount_charges_before_release_from_customs,
            $transaction->amount_taxable_imports,
            $transaction->amount_exempt_imports,
            $transaction->amount_vat,
            $transaction->or_number,
            $transaction->vat_payment_date?->format('Y-m-d'),
        ];
    }
}
