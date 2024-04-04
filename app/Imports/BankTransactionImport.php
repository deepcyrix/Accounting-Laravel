<?php

namespace App\Imports;

use App\Concerns\ExcelSkipsFailures;
use App\Exports\ImportFailureExport;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use App\Models\User;
use App\Notifications\FailedImportNotification;
use App\Notifications\ImportNotification;
use Carbon\Carbon;
use DateTime;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Events\ImportFailed;
use Maatwebsite\Excel\DefaultValueBinder;
use Maatwebsite\Excel\Events\AfterImport;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class BankTransactionImport extends DefaultValueBinder implements ToModel, WithHeadingRow, 
SkipsEmptyRows, WithUpserts, WithValidation, SkipsOnFailure, WithCustomValueBinder, 
WithChunkReading, WithBatchInserts, WithMultipleSheets, WithEvents
{
    use ExcelSkipsFailures;
    use Importable;

    public $bank_account_id;
    public BankAccount $bankAccount;
    public $organization_id;
    public $creator_id;
    public $decrypted_account_number;
    public $success_rows = 0;
    public $failed_rows = 0;
    public $skipped_rows = 0;
    public $importedBy;

    // set the preferred date format
    private $date_format = 'Y-m-d';

    // set the columns to be formatted as dates
    // Specify the cell location not column name
    private $date_columns = ['C'];

    // bind date formats to column defined above
    public function bindValue(Cell $cell, $value)
    {
        if (in_array($cell->getColumn(), $this->date_columns)) {
            $cell->setValueExplicit(Date::excelToDateTimeObject($value)->format($this->date_format), DataType::TYPE_STRING);

            return true;
        }
        // else return default behavior
        return parent::bindValue($cell, $value);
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
            ImportFailed::class => function(ImportFailed $event) {
                $this->importedBy->notify(new FailedImportNotification('Bank Transaction',$this->creator_id));
            },
            AfterImport::class => function(AfterImport $event){
                
                $parsedFailure = $this->getParsedFailures();
                $failedRowsCount = $parsedFailure->count();
                $array_action = null;

                if ($this?->failures()?->isNotEmpty() ?? false) {
                    $fileType = 'xlsx';
                    $fileName = "{$this->bankAccount->bank_filter}-bank-transaction-import";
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

    public function __construct($bank_account_id, $organization_id, $creator_id)
    {
        // $this->users = User::all(['id', 'name'])->pluck('id', 'name');
        $this->bank_account_id = $bank_account_id;
        $this->organization_id = $organization_id;
        $this->creator_id = $creator_id;
        $this->bankAccount = BankAccount::with('bank')->find($bank_account_id);
        $this->decrypted_account_number = decrypt($this->bankAccount->account_number);
        $this->importedBy = User::find($creator_id);
    }

    public function rules(): array
    {
        return [
            'bank_account' => ['required', 'string', function ($attribute, $value, $fail) {
                if ($value !== $this->bankAccount->bank_filter) {
                    $fail('The Bank Account does not match the expected bank account.');
                }
            }],
            'transaction_date' => ['required', 'date', function ($attribute, $value, $fail) {
                $date = DateTime::createFromFormat('Y-m-d', $value);
                if (!$date || $date->format('Y-m-d') !== $value) {
                    $fail('The Transaction Date must be in the format YYYY-MM-DD.');

                    return;
                }
                $confirmedEntry = BankBalance::accountWide($this->bank_account_id)
                    ->dateWide($date)
                    ->whereStatus('confirmed')
                    ->latest()
                    ->first();

                if ($confirmedEntry) {
                    $fail('The Transaction Date, date has a confirmed balance.');
                }
            }],
            'description' => ['required', 'max:255', 'string'],
            'withdrawal' => ['nullable', 'numeric'],
            'deposit' => ['nullable', 'numeric'],
            'vat_output' => ['nullable', 'numeric'],
            'vat_input' => ['nullable', 'numeric'],
            'remarks' => ['nullable', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:255'],
            'balance' => ['required', 'numeric'],
        ];
    }

    /**
     * @return array
     */
    public function customValidationMessages()
    {
        return [
            'bank_account.required' => 'Bank Account Column is required.',
            'bank_account.string' => 'Bank Account must be string.',
            'transaction_date.required' => 'Transaction Date Column is required.',
            'transaction_date.date' => 'Transaction Date Column must be a date value.',
            'description.required' => 'Description Column is required.',
            'description.max' => 'Description Column has reach maximum characters',
            'description.string' => 'Description Column must be string',
            'withdrawal.numeric' => 'Withdrawal Column must a number.',
            'deposit.numeric' => 'Deposit Column must be a number',
            'vat_output.numeric' => 'VAT Output Column must be a number',
            'vat_input.numeric' => 'VAT Input Column must be a number',
            'remarks.string' => 'Remarks Column must be string.',
            'remarks.max' => 'Remarks Column has reach maximum characters',
            'reference.string' => 'Reference Column must be string.',
            'reference.max' => 'Reference Column has reach maximum characters',
            'balance.required' => 'Balance Column is required.',
            'balance.numeric' => 'Balance Column must be a number.',
        ];
    }

    public function model(array $row)
    {
        if (isset($row['bank_account']) && $row['bank_account'] !== $this->bankAccount->bank_filter) {
            $this->skipped_rows++;
            return null; // Skip this row (ignore it)
        }

        $bankTransaction = null;
        if (isset($row['code'])) {
            $bankTransaction = BankTransaction::where('organization_id', $this->organization_id)
                ->where('code', '=', $row['code'])->first();
        }

        // Assuming it's a string date representation
        $requestDate = Carbon::parse($row['transaction_date']);

        $confirmedEntry = BankBalance::accountWide($this->bank_account_id)
            ->dateWide($requestDate) //get runing entry by date
            ->whereStatus('confirmed')
            ->latest()
            ->first();

        if ($confirmedEntry) {
            //case: balance for date has been confirmed, abort new transaction entry for this date
            return null; // Skip this row (ignore it)
        }

        $runningEntry = BankBalance::accountWide($this->bank_account_id)
            ->dateWide($requestDate) //get runing entry by date
            ->whereStatus('running')->latest()->first();

        if (!$runningEntry) {
            BankBalance::updateOrCreate(
                [
                    'date' => $requestDate ?? '',
                    'status' => 'running' ?? '',
                ],
                [
                    'organization_id' => $this->organization_id,
                    'bank_account_id' => $this->bankAccount->id,
                    'date' => $requestDate,
                    'balance' => $row['balance'],
                    'status' => 'running',
                    'remarks' => 'Running Balance',
                ]
            );
        }
        if ($runningEntry) {
            $runningEntry->balance = $row['balance'];
            $runningEntry->save();
        }

        if (!$bankTransaction) {
            $bankTransaction = new BankTransaction();
            ////////////////////////////////////
            ///// generated Code from Model ////
            ////////////////////////////////////
            $lastTransaction = BankTransaction::
                whereDate('date', $bankTransaction->date)
                ->where('bank_account_id', $bankTransaction->bank_account_id)
                ->orderByDesc('level')
                ->first();
            // If there's a transaction on the same date, increment the level; otherwise, set level to 1
            if ($lastTransaction) {
                $bankTransaction->level = $lastTransaction->level + 1;
            } else {
                $bankTransaction->level = 1;
            }
            $num = BankTransaction::where('bank_account_id', $this->bankAccount->id)->max('id') + 1;
            $bankTransaction->code = $this->bankAccount?->bank?->alias . substr($this->decrypted_account_number, -4) . $this->bankAccount?->currency_code . str_pad($num, 7, '0', STR_PAD_LEFT);
        }
        $bankTransaction->date = $requestDate;
        $bankTransaction->desc = $row['description'];
        $bankTransaction->withdrawal = intval($row['withdrawal']) ?? null;
        $bankTransaction->deposit = intval($row['deposit']) ?? null;
        $bankTransaction->balance = $row['balance'];
        $bankTransaction->vat_input = $row['vat_input'] != null ? $row['vat_input'] : null;
        $bankTransaction->vat_output = $row['vat_output'] != null ? $row['vat_output'] : null;
        $bankTransaction->remarks = $row['remarks'];
        $bankTransaction->reference = $row['reference'];
        $bankTransaction->bank_account_id = $this->bank_account_id;
        // $bankTransaction->source_doc = $row['Source Doc'];
        $bankTransaction->creator_id = $this->creator_id;
        $bankTransaction->organization_id = $this->organization_id;

        $this->success_rows++;

        return $bankTransaction;
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function uniqueBy()
    {
        return 'code';
    }

    public function getRowCount(): int
    {
        return $this->success_rows;
    }
}
