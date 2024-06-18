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
use App\Rules\DecryptBase64;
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

    public function __construct(Organization $organization, $creator_id)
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


    // public function registerEvents(): array
    // {
    //     return [
    //         ImportFailed::class => function (ImportFailed $event) {
    //             // $this->importedBy->notify(new FailedImportNotification('Customer', $this->creator_id));
    //         },
    //         AfterImport::class => function (AfterImport $event) {
    //             $parsedFailure = $this->getParsedFailures();
    //             $failedRowsCount = $parsedFailure->count();
    //             $array_action = null;

    //             if ($this?->failures()?->isNotEmpty() ?? false) {
    //                 $fileType = 'xlsx';
    //                 $fileName = "{$this->organization->code}-customer-import";
    //                 $timestamp = now()->format('Y-m-d-H-i-s');
    //                 $fileError = "{$fileName}-{$timestamp}-errors.{$fileType}";

    //                 (new ImportFailureExport($parsedFailure))
    //                     ->store("imports/temp/{$fileError}", 'local_public');

    //                 $array_action = [[
    //                     'type' => 'url',
    //                     'display' => 'Download for more information about failed rows.',
    //                     'link' => Storage::url("imports/temp/{$fileError}"),
    //                 ]];
    //             }

    //             $this->importedBy->notify(new ImportNotification(
    //                 $this->creator_id,
    //                 $this->success_rows,
    //                 $this->skipped_rows,
    //                 $failedRowsCount, // Failed Rows count
    //                 $parsedFailure,
    //                 $array_action
    //             ));
    //         },
    //     ];
    // }

    public function onRow(Row $row)
    {
        $row = $row->toArray();

        $entry = Customer::where('code', '=', deobfuscate($row['Code']))->first();
        if (!$entry) {
            $entry = new Customer();

            //////////////////////////////////////
            ///// generated Code from Model   ////
            ///// update this portion if      ////
            ///// there is change in creating ////
            ///// event.                      ////
            //////////////////////////////////////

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
        $entry->saveQuietly(); // won't trigger creating event observer

        if (!empty($row['Address Type']) || !empty($row['Line 1']) || !empty($row['City']) || !empty($row['Region']) || !empty($row['Country']) || !empty($row['Zip'])) {
            // At least one address-related field is present, so create or update the address
            $address = Address::updateOrCreate(
                ['id' => deobfuscate($row['Address ID'])],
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
            'Code' => [
                'nullable',
                // 'exists:mysql.customers,code',
                new DecryptBase64('customers', 'code', 'Customer Code does not exists.'),
            ],
            'Company' => 'nullable|required_without_all:First Name,Middle Name,Last Name|string|max:100',
            'First Name' => 'nullable|required_without:Company|required_with:Last Name, Middle Name|string|max:50',
            'Middle Name' => 'nullable|string|max:50',
            'Last Name' => 'nullable|required_without:Company|required_with:First Name, Middle Name|string|max:50',
            'Email' => 'nullable|email',
            'TIN' => 'nullable|regex:/^[\-0-9]+$/|min:9|max:12',
            'Contact Num' => 'nullable|regex:/^09\d{2}[\s-]?\d{3}[\s-]?\d{4}$/|min:10',
            'Address ID' => [
                'nullable',
                // 'exists:mysql.addresses,id'
                new DecryptBase64('addresses', 'id', 'Address ID does not exists.'),
            ],
            'Address Type' => [
                'nullable',
                'required_with:Line 1,Line 2,City,Region,Country,Zip,Address ID',
                'string',
                function ($attribute, $value, $fail) {
                    $allowedValues = ['primary', 'billing', 'others'];
                    if (!in_array(strtolower($value), array_map('strtolower', $allowedValues))) {
                        $fail($attribute . ' is invalid.');
                    }
                },
            ],
            'Line 1' => 'nullable|required_with:Line 2,City,Region,Country,Zip,Address ID,Address Type|string|max:255',
            'Line 2' => 'nullable|string|max:255',
            'City' => 'nullable|required_with:Line 1,Line 2,Region,Country,Zip,Address ID,Address Type|string|max:255',
            'Region' => 'nullable|required_with:Line 1,Line 2,City,Country,Zip,Address ID,Address Type|string|max:255',
            'Country' => 'nullable|required_with:Line 1,Line 2,City,Region,Zip,Address ID,Address Type|string|max:255',
            'Zip' => 'nullable|required_with:Line 1,Line 2,City,Region,Country,Address ID,Address Type|max:20',
        ];
    }

    /**
     * @return array
     */
    public function customValidationMessages() : array
    {
        return [
            'Code.exists' => 'Code Column does not exists.',
            'Company.required_without_all' => 'Company Column is required when First Name, Middle Name and Last Name Columns are not present.',
            'Company.string' => 'Company Column must be string',
            'Company.max' => 'Company Column has reach maximum characters.',
            'First Name.required_without' => 'First Name Column is required when Company Column is not Present.',
            'First Name.required_with' => 'First Name Column is required when Middle Name or Last Name columns are Present.',
            'First Name.string' => 'First Name Column must be string',
            'First Name.max' => 'First Name Column has reach maximum characters.',
            'Middle Name.string' => 'Middle Name Column must be string',
            'Middle Name.max' => 'Middle Name Column has reach maximum characters.',
            'Last Name.required_without' => 'Last Name Column is required when Company Column is not Present.',
            'Last Name.required_with' => 'Last Name Column is required when Middle Name or First Name columns are Present.',
            'Email.email' => 'Email Column invalid format of email.',
            'TIN.min' => 'TIN Column must be at least 9 entry.',
            'TIN.max' => 'TIN Column has reach maximum characters.',
            'Contact Num.min' => 'Contact Num Column must be at least 10 entry.',
            'Address Type.required_with' => 'Address Type Column is required when any Address related columns are present.',
            'Address Type.string' => 'Address Type Column must be string',
            'Line 1.required_with' => 'Line 1 Column is required when any Address related columns are present.',
            'Line 1.string' => 'Line 1 Column must be string',
            'Line 1.max' => 'Line 1 Column has reach maximum characters.',
            'Line 2.string' => 'Line 2 Column must be string',
            'Line 2.max' => 'Line 2 Column has reach maximum characters.',
            'City.required_with' => 'City Column is required when any Address related columns are present.',
            'City.string' => 'City Column must be string',
            'City.max' => 'City Column has reach maximum characters.',
            'Region.required_with' => 'Region Column is required when any Address related columns are present.',
            'Region.string' => 'Region Column must be string',
            'Region.max' => 'Region Column has reach maximum characters.',
            'Country.required_with' => 'Country Column is required when any Address related columns are present.',
            'Country.string' => 'Country Column must be string',
            'Country.max' => 'Country Column has reach maximum characters.',
            'Zip.required_with' => 'Zip Column is required when any Address related columns are present.',
            'Zip.string' => 'Zip Column must be string',
            'Zip.max' => 'Zip Column has reach maximum characters.',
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
