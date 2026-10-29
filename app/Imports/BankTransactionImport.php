<?php

namespace App\Imports;

use App\Concerns\ExcelSkipsFailures;
use App\Exports\ImportFailureExport;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\User;
use App\Notifications\FailedImportNotification;
use App\Notifications\ImportNotification;
use App\Rules\Banking\ValidTransactionDateRule;
use App\Services\Banking\BankTransactionSequencer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\DefaultValueBinder;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\ImportFailed;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class BankTransactionImport extends DefaultValueBinder implements SkipsEmptyRows, SkipsOnFailure, ToModel, WithChunkReading, WithCustomValueBinder, WithEvents, WithHeadingRow, WithMultipleSheets, WithUpserts, WithValidation, WithCalculatedFormulas
{
    use ExcelSkipsFailures;
    use Importable;
    use RemembersRowNumber;

    public $bank_account_id;

    public $bankAccount;

    public $organization_id;

    public $creator_id;

    public $decrypted_account_number;

    public $success_rows = 0;

    public $failed_rows = 0;

    public $skipped_rows = 0;

    public $importedBy;

    private array $datesToResequence = [];

    private array $sourceRowsByDateAndCode = [];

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
                $this->importedBy->notify(new FailedImportNotification('Bank Transaction', $this->creator_id));
            },
            AfterImport::class => function (AfterImport $event) {
                $sequenceWarnings = $this->resequenceTransactions();
                $parsedFailure = $this->getParsedFailures();
                $failedRowsCount = $parsedFailure->count();
                $array_action = null;

                if ($this?->failures()?->isNotEmpty() ?? false) {
                    $fileType = 'xlsx';
                    $fileName = "{$this->bankAccount->bank_filter}-bank-transaction-import";
                    $timestamp = now()->format('Y-m-d-H-i-s');
                    $fileError = "{$fileName}-{$timestamp}-errors.{$fileType}";

                    (new ImportFailureExport($parsedFailure))
                        ->store("imports/temp/{$fileError}", 'local_public');

                    $array_action = [[
                        'type' => 'url',
                        'display' => 'Download for more information about failed rows.',
                        'link' => Storage::url("imports/temp/{$fileError}"),
                    ]];
                }

                if ($sequenceWarnings !== []) {
                    $fileType = 'xlsx';
                    $fileName = "{$this->bankAccount->bank_filter}-bank-transaction-sequence-warnings";
                    $timestamp = now()->format('Y-m-d-H-i-s');
                    $fileError = "{$fileName}-{$timestamp}.{$fileType}";

                    (new ImportFailureExport(collect($sequenceWarnings)))
                        ->store("imports/temp/{$fileError}", 'local_public');

                    $array_action ??= [];
                    $array_action[] = [
                        'type' => 'url',
                        'display' => 'Download rows that could not be sequenced.',
                        'link' => Storage::url("imports/temp/{$fileError}"),
                    ];
                }

                $this->importedBy->notify(new ImportNotification(
                    $this->creator_id,
                    $this->success_rows,
                    $this->skipped_rows,
                    $failedRowsCount, // Failed Rows count
                    $parsedFailure,
                    $array_action,
                    count($sequenceWarnings)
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

    public function prepareForValidation($data, $index)
    {
        $data['Description'] = (string) $data['Description'];
        $data['Remarks'] = (string) $data['Remarks'];
        $data['Reference'] = (string) $data['Reference'];

        return $data;
    }

    public function rules(): array
    {
        return [
            'Bank Account' => ['required', 'string', function ($attribute, $value, $fail) {
                if ($value !== $this->bankAccount->bank_filter) {
                    $fail('The Bank Account does not match the expected bank account.');
                }
            }],
            'Transaction Date' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    // Validate the date by creating an instance of your custom rule
                    $rule = new ValidTransactionDateRule('bank_transactions', 'date', 'Invalid date entered.', $this->bank_account_id, $value);

                    // Run the validation
                    if (! $rule->passes($attribute, $value)) {
                        $fail($rule->message());
                    }
                },
            ],
            'Description' => ['required', 'max:255', 'string'],
            'Withdrawal' => ['nullable', 'numeric', 'max:999999999999999.99'],
            'Deposit' => ['nullable', 'numeric', 'max:999999999999999.99'],
            'Exchange Rate' => ['nullable', 'numeric', 'max:999999999999999.99'],
            // 'VAT Output' => ['nullable', 'numeric'],
            // 'VAT Input' => ['nullable', 'numeric'],
            'Remarks' => ['nullable', 'string', 'max:65535'],
            'Reference' => ['nullable', 'string', 'max:255'],
            'Balance' => ['required', 'decimal:0,2', 'max:999999999999999.99'],
        ];
    }

    /**
     * @return array
     */
    public function customValidationMessages()
    {
        return [
            'Bank Account.required' => 'Bank Account Column is required.',
            'Bank Account.string' => 'Bank Account must be string.',
            'Transaction Date.required' => 'Transaction Date Column is required.',
            'Transaction Date.date' => 'Transaction Date Column must be a date value.',
            'Description.required' => 'Description Column is required.',
            'Description.max' => 'Description Column has reach maximum characters',
            'Description.string' => 'Description Column must be string',
            'Withdrawal.numeric' => 'Withdrawal Column must a number.',
            'Deposit.numeric' => 'Deposit Column must be a number',
            'Exchange Rate.numeric' => 'Exchange Rate Column must be a number.',
            // 'VAT Output.numeric' => 'VAT Output Column must be a number',
            // 'VAT Input.numeric' => 'VAT Input Column must be a number',
            'Remarks.string' => 'Remarks Column must be string.',
            'Remarks.max' => 'Remarks Column has reach maximum characters',
            'Reference.string' => 'Reference Column must be string.',
            'Reference.max' => 'Reference Column has reach maximum characters',
            'Balance.required' => 'Balance Column is required.',
            'Balance.numeric' => 'Balance Column must be a number.',
            'balance.regex' => 'Balance invalid format. (use XX.XX format)',
        ];
    }

    public function model(array $row)
    {
        if (isset($row['Bank Account']) && $row['Bank Account'] !== $this->bankAccount->bank_filter) {
            $this->skipped_rows++;

            return null; // Skip this row (ignore it)
        }

        $bankTransaction = null;
        if (isset($row['Code'])) {
            $bankTransaction = BankTransaction::where('organization_id', $this->organization_id)
                ->where('code', '=', $row['Code'])->first();
        }

        // Assuming it's a string date representation
        $requestDate = Carbon::parse($row['Transaction Date']);
        $requestDateString = $requestDate->toDateString();

        $reconciledEntry = BankTransaction::accountWide($this->bank_account_id)
            ->dateWide($requestDate)
            ->where('recon_status', 'reconciled')
            ->latest()
            ->first();

        if ($reconciledEntry) {
            // case: balance for date has been confirmed, abort new transaction entry for this date
            $this->skipped_rows++;

            return null; // Skip this row (ignore it)
        }

        if (! $bankTransaction) {
            $bankTransaction = new BankTransaction;
            // //////////////////////////////////
            // /// generated Code from Model ////
            // //////////////////////////////////
            $lastTransaction = BankTransaction::whereDate('date', $requestDate)
                ->where('bank_account_id', $this->bankAccount->id)
                ->orderByDesc('level')
                ->withTrashed()
                ->first();
            // If there's a transaction on the same date, increment the level; otherwise, set level to 1
            if ($lastTransaction) {
                $bankTransaction->level = $lastTransaction->level + 1;
            } else {
                $bankTransaction->level = 1;
            }

            $baseCode = $this->bankAccount->bank?->alias.substr(decrypt($this->bankAccount->account_number), -4).$this->bankAccount?->currency_code;
            $num = BankTransaction::where('bank_account_id', $this->bank_account_id)->withTrashed()->max('id') + 1;
            $code = $baseCode.str_pad($num, 7, '0', STR_PAD_LEFT);

            while (BankTransaction::where('code', $code)->withTrashed()->exists()) {
                $num++;
                $code = $baseCode.str_pad($num, 7, '0', STR_PAD_LEFT);
            }

            $bankTransaction->code = $this->bankAccount?->bank?->alias.substr($this->decrypted_account_number, -4).$this->bankAccount?->currency_code.str_pad($num, 7, '0', STR_PAD_LEFT);
        }

        if ($bankTransaction->exists && $bankTransaction->date?->toDateString() !== $requestDateString) {
            $this->datesToResequence[$bankTransaction->date->toDateString()] = true;
        }

        $bankTransaction->date = $requestDate;
        $bankTransaction->desc = $row['Description'];
        $withdrawal = $row['Withdrawal'] ?? null;
        $deposit = $row['Deposit'] ?? null;
        $bankTransaction->withdrawal = $withdrawal === null || $withdrawal === '' ? 0 : $withdrawal;
        $bankTransaction->deposit = $deposit === null || $deposit === '' ? 0 : $deposit;
        $bankTransaction->balance = $row['Balance'];
        $bankTransaction->conversion_rate = $row['Exchange Rate'] ?? 0;
        // $bankTransaction->vat_input = $row['VAT Input'] != null ? $row['VAT Input'] : null;
        // $bankTransaction->vat_output = $row['VAT Output'] != null ? $row['VAT Output'] : null;
        $bankTransaction->remarks = $row['Remarks'];
        $bankTransaction->reference = $row['Reference'];
        $bankTransaction->bank_account_id = $this->bank_account_id;
        // $bankTransaction->source_doc = $row['Source Doc'];
        $bankTransaction->creator_id = $this->creator_id;
        $bankTransaction->organization_id = $this->organization_id;

        $this->datesToResequence[$requestDateString] = true;
        $this->sourceRowsByDateAndCode[$requestDateString][$bankTransaction->code] = [
            'row' => $this->getRowNumber(),
            'values' => $row,
        ];

        $this->success_rows++;

        return $bankTransaction;
    }

    private function resequenceTransactions(): array
    {
        $sequencer = new BankTransactionSequencer;
        $sequenceWarnings = [];

        $dates = array_keys($this->datesToResequence);
        sort($dates);

        foreach ($dates as $date) {
            $transactions = DB::table('bank_transactions')
                ->where('organization_id', $this->organization_id)
                ->where('bank_account_id', $this->bank_account_id)
                ->whereDate('date', $date)
                ->whereNull('deleted_at')
                ->orderBy('level')
                ->get();

            $startingBalance = BankTransaction::query()
                ->where('organization_id', $this->organization_id)
                ->where('bank_account_id', $this->bank_account_id)
                ->whereDate('date', '<', $date)
                ->orderByDesc('date')
                ->orderByDesc('level')
                ->value('balance') ?? $this->bankAccount->opening_balance;

            $orderedIds = $sequencer->order($transactions->map(fn ($transaction) => [
                'id' => $transaction->id,
                'balance' => $transaction->balance,
                'deposit' => $transaction->deposit,
                'withdrawal' => $transaction->withdrawal,
            ])->all(), $startingBalance);

            if ($orderedIds === null) {
                foreach ($transactions as $transaction) {
                    $sourceRow = $this->sourceRowsByDateAndCode[$date][$transaction->code] ?? null;
                    $sequenceWarnings[] = [
                        'values' => [
                            'Code' => $transaction->code,
                            'Transaction Date' => $date,
                            'Description' => $transaction->desc,
                            'Withdrawal' => $transaction->withdrawal,
                            'Deposit' => $transaction->deposit,
                            'Balance' => $transaction->balance,
                        ],
                        'errors' => ['Could not determine a unique order from the transaction balances.'],
                        'row' => $sourceRow['row'] ?? 'N/A',
                    ];
                }

                continue;
            }

            DB::transaction(function () use ($orderedIds) {
                foreach ($orderedIds as $index => $transactionId) {
                    DB::table('bank_transactions')
                        ->where('id', $transactionId)
                        ->update(['level' => $index + 1]);
                }
            });
        }

        return $sequenceWarnings;
    }

    public function chunkSize(): int
    {
        return 250;
    }

    public function batchSize(): int
    {
        return 250;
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
