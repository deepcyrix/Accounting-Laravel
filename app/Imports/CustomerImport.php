<?php

namespace App\Imports;

use App\Concerns\ExcelSkipsFailures;
use App\Exports\ImportFailureExport;
use App\Models\Address;
use App\Models\Customer;
use App\Models\Organization;
use App\Models\User;
use App\Notifications\FailedImportNotification;
use App\Notifications\ImportNotification;
use App\Rules\DecryptAndCheckIfExists;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\ImportFailed;
use Maatwebsite\Excel\Row;

class CustomerImport implements 
    OnEachRow,
    WithHeadingRow,
    SkipsEmptyRows,
    SkipsOnFailure,
    WithValidation,
    WithChunkReading,
    WithMultipleSheets,
    WithUpserts,
    WithEvents
{
    use ExcelSkipsFailures;
    use Importable;

    public $organization;
    public $creator_id;
    public $importedBy;
    public $success_rows = 0;
    public $skipped_rows = 0;

    public function __construct(Organization $organization,$creator_id)
    {
        $this->organization = $organization;
        $this->creator_id = $creator_id;
        $this->importedBy = User::find($creator_id);
    }

    /**
     * @return array
     * First Sheet only will be imported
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
                // $this->importedBy->notify(new FailedImportNotification('Customer', $this->creator_id));
            },
            AfterImport::class => function (AfterImport $event) {
                $parsedFailure = $this->getParsedFailures();
                $failedRowsCount = $parsedFailure->count();
                $array_action = null;

                if ($this?->failures()?->isNotEmpty() ?? false) {
                    $fileType = 'xlsx';
                    $fileName = "{$this->organization->code}-customer-import";
                    $fileError = "{$fileName}-errors.{$fileType}";

                    (new ImportFailureExport($parsedFailure))
                        ->store("imports/temp/{$fileError}", 'local_public');

                    $array_action = [[
                        'type' => 'url',
                        'display' => 'Download for more information about failed rows.',
                        'link' => Storage::url("imports/temp/{$fileError}"),
                    ]];
                }

                $this->importedBy->notify(new ImportNotification(
                    $this->creator_id,
                    $this->success_rows,
                    $this->skipped_rows,
                    $failedRowsCount, // Failed Rows count
                    $parsedFailure,
                    $array_action
                ));
            },
        ];
    }
    public function onRow(Row $row)
    {
        $row = $row->toArray();

        $entry = Customer::where('code', '=', $row['Code'])->first();
        if(!$entry){
            $entry = new Customer();

            ////////////////////////////////////
            ///// generated Code from Model ////
            ////////////////////////////////////

            $entry->organization_id = $this->organization->id;
            $baseCode = 'CS' . date('ymd');
            $num = Customer::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode . str_pad($num, 6, '0', STR_PAD_LEFT);

            while (Customer::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode . str_pad($num, 6, '0', STR_PAD_LEFT);
            }
            $entry->code = $code;
        }
        $entry->company_name = null;
        $entry->first_name = null;
        $entry->middle_name = null;
        $entry->last_name = null;
        if ($row['Company']) {
            $entry->company_name = $row['Company'];
        }
        if (!$row['Company']) {
            $entry->first_name = $row['First Name'];
            $entry->middle_name = $row['Middle Name'];
            $entry->last_name = $row['Last Name'];
        }
        // $entry->organization_id = $this->organization->id;
        $entry->email = $row['Email'];
        $entry->tin = $row['TIN'];
        $entry->contact_num = $row['Contact Num'];
        $entry->saveQuietly();
        if (!empty($row['Address Type']) || !empty($row['Line 1']) || !empty($row['City']) || !empty($row['Region']) || !empty($row['Country']) || !empty($row['Zip'])) {
            // At least one address-related field is present, so create or update the address
            $address = Address::updateOrCreate(
                ['id' => $row['Address ID']],
                [
                    'type' => $row['Address Type'],
                    'line' => $row['Line 1'],
                    'line2' => $row['Line 2'],
                    'city' => $row['City'],
                    'region' => $row['Region'],
                    'country' => $row['Country'],
                    'is_active'=> $row['Set As Default Address(yes or no)'] == 'yes' ? true : false,
                    'zip' => !empty($row['Zip']) ? $row['Zip'] : null,
                ]
            );
            $entry->addresses()->save($address);
        }
        $this->success_rows++;
    }

    public function rules(): array
    {
        return [
            'Code' => 'nullable|exists:mysql.customers,code',
            'Company' => 'nullable|required_without_all:First Name,Middle Name,Last Name|string|max:50',
            'First Name' => 'nullable|required_without:Company|required_with:Last Name, Middle Name|string|max:50',
            'Middle Name' => 'nullable|string|max:50',
            'Last Name' => 'nullable|required_without:Company|required_with:First Name, Middle Name|string|max:50',
            'Email' => 'nullable|email',
            'TIN' => 'nullable|regex:/^[\-0-9]+$/|min:9|max:12',
            'Contact Num' => 'nullable|regex:/^[\+\-]?\d{10,}$/|min:10',
            'Address ID' => [
                'nullable',
                'exists:mysql.addresses,id' 
                // new DecryptAndCheckIfExists('addresses','Address ID','Address ID does not exists.')
            ],
            'Address Type' => [
                'nullable',
                'required_with:Line 1,Line 2,City,Region,Country,Zip,Address ID',
                'string',
                function ($attribute, $value, $fail) {
                    $allowedValues = ['primary', 'billing', 'others'];
                    if (!in_array(strtolower($value), array_map('strtolower', $allowedValues))) {
                        $fail($attribute.' is invalid.');
                    }
                },
            ],
            'Line 1' => 'nullable|required_with:Line 2,City,Region,Country,Zip,Address ID,Address Type|string|max:255',
            'Line 2' => 'nullable|string|max:255',
            'City' => 'nullable|required_with:Line 1,Line 2,Region,Country,Zip,Address ID,Address Type|string|max:255',
            'Region' => 'nullable|required_with:Line 1,Line 2,City,Country,Zip,Address ID,Address Type|string|max:255',
            'Country' => 'nullable|required_with:Line 1,Line 2,City,Region,Zip,Address ID,Address Type|string|max:255',
            'Zip' => 'nullable|required_with:Line 1,Line 2,City,Region,Country,Address ID,Address Type|max:20'
        ];
    }

    /**
     * @return array
     */
    public function customValidationMessages() : array
    {
        return [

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
