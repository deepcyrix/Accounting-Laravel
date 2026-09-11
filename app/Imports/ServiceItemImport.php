<?php

namespace App\Imports;

use App\Concerns\ExcelSkipsFailures;
use App\Exports\ImportFailureExport;
use App\Models\Inflows\ServiceItem;
use App\Models\Organization;
use App\Models\User;
use App\Notifications\ImportNotification;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\ImportFailed;
use Maatwebsite\Excel\Row;

class ServiceItemImport implements OnEachRow, SkipsEmptyRows, SkipsOnFailure, WithChunkReading, WithEvents, WithHeadingRow, WithMultipleSheets, WithUpserts, WithValidation
{
    use ExcelSkipsFailures;
    use Importable;

    public $organization;

    public $creator_id;

    public $importedBy;

    public $success_rows = 0;

    public $skipped_rows = 0;

    public function __construct(Organization $organization, $creator_id)
    {
        $this->organization = $organization;
        $this->creator_id = $creator_id;
        $this->importedBy = User::find($creator_id);
    }

    /**
     * @return array
     *               First Sheet only will be imported
     */
    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function registerEvents(): array
    {
        return [
            ImportFailed::class => function (ImportFailed $event) {
                // $this->importedBy->notify(new FailedImportNotification('Service Item', $this->creator_id));
            },
            AfterImport::class => function (AfterImport $event) {
                $parsedFailure = $this->getParsedFailures();
                $failedRowsCount = $parsedFailure->count();
                $array_action = null;

                if ($this?->failures()?->isNotEmpty() ?? false) {
                    $fileType = 'xlsx';
                    $fileName = "{$this->organization->code}-service-item-import";
                    $timestamp = now()->format('Y-m-d-H-i-s');
                    $fileError = "{$fileName}-{$timestamp}-errors.{$fileType}";

                    try {
                        (new ImportFailureExport($parsedFailure))
                            ->store("imports/temp/{$fileError}", 'local_public');

                        $array_action = [[
                            'type' => 'url',
                            'display' => 'Download for more information about failed rows.',
                            'link' => Storage::url("imports/temp/{$fileError}"),
                        ]];

                        $this->importedBy->notify(new ImportNotification(
                            $this->creator_id,
                            $this->success_rows,
                            $this->skipped_rows,
                            $failedRowsCount, // Failed Rows count
                            $parsedFailure,
                            $array_action
                        ));

                    } catch (\Exception $e) {
                        // Do nothing if file does not exist
                    }
                }
            },
        ];
    }

    public function onRow(Row $row)
    {
        $row = $row->toArray();

        $code = ! empty($row['Code']) ? $row['Code'] : null;
        $entry = null;

        if ($code) {
            $entry = ServiceItem::where('code', $code)
                ->where('organization_id', $this->organization->id)
                ->first();
        }

        if (! $entry) {
            $entry = new ServiceItem();
            $entry->organization_id = $this->organization->id;
            $entry->code = generateModelCode($entry, 'SI', false, null, null, $this->organization->id);
            $entry->category = 'service';
            $entry->created_by = $this->creator_id;
        } else {
            $entry->modified_by = $this->creator_id;
        }

        $entry->name = $row['Name'];
        $entry->description = $row['Description'] ?? null;
        $entry->unit = $row['Unit'] ?? null;
        $entry->duration = $row['Quantity'] ?? null;
        $entry->amount = $row['Amount'];
        $entry->kind = $row['Kind'];
        $entry->vat_type = $row['VAT Type'];
        $entry->saveQuietly();

        if (! $code) {
            createMoneyable($entry);
        }

        $this->success_rows++;
    }

    public function rules(): array
    {
        return [
            'Code' => 'nullable|string|max:50',
            'Name' => 'required|string|max:255',
            'Amount' => 'required|numeric',
            'Unit' => 'nullable|string|max:50',
            'Quantity' => 'nullable|numeric',
            'Kind' => [
                'required',
                function ($attribute, $value, $fail) {
                    $allowedValues = ['exvat', 'incvat'];
                    if (! in_array(strtolower($value), $allowedValues)) {
                        $fail($attribute.' is invalid. Allowed values: Ex VAT, Inc VAT.');
                    }
                },
            ],
            'VAT Type' => [
                'required',
                function ($attribute, $value, $fail) {
                    $allowedValues = ['VATable', 'VAT Exempt', 'VAT Zero_Rated', 'Non-VAT'];
                    if (! in_array($value, $allowedValues)) {
                        $fail($attribute.' is invalid. Allowed values: VATable, VAT Exempt, VAT Zero_Rated, Non-VAT.');
                    }
                },
            ],
            'Description' => 'nullable|string|max:255',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'Code.string' => 'Code Column must be a valid text.',
            'Code.max' => 'Code Column has reached maximum characters.',
            'Name.required' => 'Name Column is required.',
            'Name.string' => 'Name Column must be a valid text.',
            'Name.max' => 'Name Column has reached maximum characters.',
            'Amount.required' => 'Amount Column is required.',
            'Amount.numeric' => 'Amount Column must be a number.',
            'Unit.string' => 'Unit Column must be a valid text.',
            'Unit.max' => 'Unit Column has reached maximum characters.',
            'Quantity.numeric' => 'Quantity Column must be a number.',
            'Kind.required' => 'Kind Column is required.',
            'VAT Type.required' => 'VAT Type Column is required.',
            'Description.string' => 'Description Column must be a valid text.',
            'Description.max' => 'Description Column has reached maximum characters.',
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function uniqueBy()
    {
        return 'code';
    }
}
