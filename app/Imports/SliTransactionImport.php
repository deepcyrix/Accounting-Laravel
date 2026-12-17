<?php

namespace App\Imports;

use App\Models\Outflows\SliTransaction;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class SliTransactionImport implements SkipsEmptyRows, ToModel, WithHeadingRow, WithMultipleSheets, WithValidation
{
    public function __construct(
        private readonly int $organizationId,
        private readonly int $creatorId,
    ) {}

    public function prepareForValidation(array $row, int $_): array
    {
        foreach ([
            'Taxable Month' => 'taxable_month',
            'Sequence #' => 'sequence_number',
            'Import Entry Number' => 'import_entry_number',
            'Assessment/Release Date' => 'assessment_release_date',
            'Registered Name' => 'registered_name',
            'Importation Date' => 'importation_date',
            'Country of Origin' => 'country_of_origin',
            'Amount of Total Landed Cost' => 'amount_total_landed_cost',
            'Amount of Dutiable Value' => 'amount_dutiable_value',
            'Amount of Charges Before Release from Customs' => 'amount_charges_before_release_from_customs',
            'Amount of Taxable Imports' => 'amount_taxable_imports',
            'Amount of Exempt Imports' => 'amount_exempt_imports',
            'Amount of VAT' => 'amount_vat',
            'OR Number' => 'or_number',
            'Date of VAT Payment' => 'vat_payment_date',
            'sequence' => 'sequence_number',
            'date_of_vat_payment' => 'vat_payment_date',
            'amount_of_total_landed_cost' => 'amount_total_landed_cost',
            'amount_of_dutiable_value' => 'amount_dutiable_value',
            'amount_of_charges_before_release_from_customs' => 'amount_charges_before_release_from_customs',
            'amount_of_taxable_imports' => 'amount_taxable_imports',
            'amount_of_exempt_imports' => 'amount_exempt_imports',
            'amount_of_vat' => 'amount_vat',
        ] as $heading => $field) {
            if (\array_key_exists($heading, $row) && ! \array_key_exists($field, $row)) {
                $row[$field] = $row[$heading];
            }
        }

        foreach (['taxable_month', 'assessment_release_date', 'importation_date', 'vat_payment_date'] as $field) {
            $row[$field] = $this->normalizeDate($row[$field] ?? null);
        }

        foreach ([
            'amount_total_landed_cost',
            'amount_dutiable_value',
            'amount_charges_before_release_from_customs',
            'amount_taxable_imports',
            'amount_exempt_imports',
            'amount_vat',
        ] as $field) {
            if (($row[$field] ?? null) === '') {
                $row[$field] = null;
            } elseif (isset($row[$field]) && \is_string($row[$field])) {
                $row[$field] = str_replace(',', '', trim($row[$field]));
            }
        }

        foreach (['import_entry_number', 'registered_name', 'country_of_origin', 'or_number'] as $field) {
            if (isset($row[$field]) && ! \is_string($row[$field])) {
                $row[$field] = (string) $row[$field];
            }
        }

        return $row;
    }

    public function rules(): array
    {
        return [
            'taxable_month' => ['required', 'date_format:Y-m-d'],
            'sequence_number' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'import_entry_number' => ['required', 'string', 'max:255'],
            'assessment_release_date' => ['required', 'date_format:Y-m-d'],
            'registered_name' => ['required', 'string', 'max:255'],
            'importation_date' => ['required', 'date_format:Y-m-d'],
            'country_of_origin' => ['required', 'string', 'max:255'],
            'amount_total_landed_cost' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'amount_dutiable_value' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'amount_charges_before_release_from_customs' => ['nullable', 'numeric', 'decimal:0,2', 'min:0'],
            'amount_taxable_imports' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'amount_exempt_imports' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'amount_vat' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'or_number' => ['required', 'string', 'max:255'],
            'vat_payment_date' => ['required', 'date_format:Y-m-d'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'taxable_month.date_format' => 'Taxable Month must use the YYYY-MM-DD format.',
            'assessment_release_date.date_format' => 'Assessment/Release Date must use the YYYY-MM-DD format.',
            'importation_date.date_format' => 'Importation Date must use the YYYY-MM-DD format.',
            'vat_payment_date.date_format' => 'Date of VAT Payment must use the YYYY-MM-DD format.',
        ];
    }

    public function sheets(): array
    {
        return [0 => $this];
    }

    public function model(array $row): SliTransaction
    {
        $transaction = new SliTransaction([
            'organization_id' => $this->organizationId,
            'creator_id' => $this->creatorId,
            'taxable_month' => $row['taxable_month'],
            'sequence_number' => $row['sequence_number'],
            'import_entry_number' => $row['import_entry_number'],
            'assessment_release_date' => $row['assessment_release_date'],
            'registered_name' => $row['registered_name'],
            'importation_date' => $row['importation_date'],
            'country_of_origin' => $row['country_of_origin'],
            'amount_total_landed_cost' => $row['amount_total_landed_cost'],
            'amount_dutiable_value' => $row['amount_dutiable_value'],
            'amount_charges_before_release_from_customs' => $row['amount_charges_before_release_from_customs'] ?? null,
            'amount_taxable_imports' => $row['amount_taxable_imports'],
            'amount_exempt_imports' => $row['amount_exempt_imports'],
            'amount_vat' => $row['amount_vat'],
            'or_number' => $row['or_number'],
            'vat_payment_date' => $row['vat_payment_date'],
        ]);

        $transaction->code = DB::transaction(
            fn () => generateModelCode($transaction, 'SLI', true, null, null, $this->organizationId)
        );

        return $transaction;
    }

    private function normalizeDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        if (\is_numeric($value) && (float) $value >= 1 && (float) $value <= 2958465) {
            return Date::excelToDateTimeObject((float) $value)->format('Y-m-d');
        }

        return (string) $value;
    }
}
