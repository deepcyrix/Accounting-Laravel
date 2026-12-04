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
use Maatwebsite\Excel\Validators\Failure;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class BankTransactionImport extends DefaultValueBinder implements SkipsEmptyRows, SkipsOnFailure, ToModel, WithCalculatedFormulas, WithChunkReading, WithCustomValueBinder, WithEvents, WithHeadingRow, WithMultipleSheets, WithUpserts, WithValidation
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

    private ?int $nextCodeNumber = null;

    private array $reservedCodes = [];

    private bool $stoppedForNegativeBalance = false;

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
                $this->resequenceTransactions();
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

                $this->importedBy->notify(new ImportNotification(
                    $this->creator_id,
                    $this->success_rows,
                    $this->skipped_rows,
                    $failedRowsCount, // Failed Rows count
                    $parsedFailure,
                    $array_action,
                    0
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
        ];
    }

    public function model(array $row)
    {
        if (isset($row['Bank Account']) && $row['Bank Account'] !== $this->bankAccount->bank_filter) {
            $this->skipped_rows++;

            return null; // Skip this row (ignore it)
        }

        if ($this->stoppedForNegativeBalance) {
            $this->recordBalanceFailure(
                $row,
                'This row was skipped because an earlier transaction would make the running balance negative.'
            );

            return null;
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
            $bankTransaction->code = $this->nextTransactionCode();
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
        $previousBalance = $this->previousBalance($requestDate, $bankTransaction);
        $calculatedBalance = round(
            (float) $previousBalance - (float) $bankTransaction->withdrawal + (float) $bankTransaction->deposit,
            2
        );

        if ($calculatedBalance < 0) {
            $this->stoppedForNegativeBalance = true;
            $this->recordBalanceFailure(
                $row,
                'This transaction would make the running balance negative. This row and all following rows were skipped.'
            );

            return null;
        }

        $bankTransaction->balance = $calculatedBalance;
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

        $this->success_rows++;

        return $bankTransaction;
    }

    private function previousBalance(Carbon $date, BankTransaction $bankTransaction): float
    {
        $previousTransactions = BankTransaction::query()
            ->where('organization_id', $this->organization_id)
            ->where('bank_account_id', $this->bank_account_id)
            ->where(function ($query) use ($date, $bankTransaction) {
                $query->whereDate('date', '<', $date)
                    ->orWhere(function ($sameDateQuery) use ($date, $bankTransaction) {
                        $sameDateQuery->whereDate('date', $date)
                            ->where(function ($levelQuery) use ($bankTransaction) {
                                $levelQuery->where('level', '<', $bankTransaction->getAttribute('level'));

                                if ($bankTransaction->exists) {
                                    $levelQuery->orWhere(function ($sameLevelQuery) use ($bankTransaction) {
                                        $sameLevelQuery->where('level', $bankTransaction->getAttribute('level'))
                                            ->where('id', '<', $bankTransaction->getKey());
                                    });
                                }
                            });
                    });
            });

        if ($bankTransaction->exists) {
            $previousTransactions->where('id', '!=', $bankTransaction->getKey());
        }

        $previousBalance = $previousTransactions
            ->orderByDesc('date')
            ->orderByDesc('level')
            ->orderByDesc('id')
            ->value('balance');

        return (float) ($previousBalance ?? data_get($this->bankAccount, 'opening_balance', 0));
    }

    private function recordBalanceFailure(array $row, string $message): void
    {
        $rowNumber = $this->getRowNumber();
        if (\is_int($rowNumber) === false) {
            throw new \LogicException('The import row number is unavailable for balance validation.');
        }

        $this->onFailure(new Failure($rowNumber, 'Withdrawal', [$message], $row));
    }

    private function nextTransactionCode(): string
    {
        $baseCode = $this->bankAccount->bank?->alias.substr($this->decrypted_account_number, -4).$this->bankAccount?->currency_code;
        $this->nextCodeNumber ??= BankTransaction::where('bank_account_id', $this->bank_account_id)
            ->withTrashed()
            ->max('id') + 1;

        do {
            $code = $baseCode.str_pad($this->nextCodeNumber++, 7, '0', STR_PAD_LEFT);
        } while (isset($this->reservedCodes[$code]) || BankTransaction::where('code', $code)->withTrashed()->exists());

        $this->reservedCodes[$code] = true;

        return $code;
    }

    private function resequenceTransactions(): void
    {
        if ($this->datesToResequence === []) {
            return;
        }

        $dates = array_keys($this->datesToResequence);
        sort($dates);
        $firstDate = $dates[0];

        $startingBalance = BankTransaction::query()
            ->where('organization_id', $this->organization_id)
            ->where('bank_account_id', $this->bank_account_id)
            ->whereDate('date', '<', $firstDate)
            ->orderByDesc('date')
            ->orderByDesc('level')
            ->orderByDesc('id')
            ->value('balance') ?? $this->bankAccount->opening_balance ?? 0;

        $transactions = DB::table('bank_transactions')
            ->where('organization_id', $this->organization_id)
            ->where('bank_account_id', $this->bank_account_id)
            ->whereDate('date', '>=', $firstDate)
            ->whereNull('deleted_at')
            ->orderBy('date')
            ->orderBy('level')
            ->orderBy('id')
            ->get();

        $updates = (new BankTransactionSequencer)->recalculate(
            $transactions->map(fn ($transaction) => (array) $transaction)->all(),
            $startingBalance
        );

        DB::transaction(function () use ($updates) {
            foreach ($updates as $update) {
                DB::table('bank_transactions')
                    ->where('organization_id', $this->organization_id)
                    ->where('bank_account_id', $this->bank_account_id)
                    ->where('id', $update['id'])
                    ->update([
                        'level' => $update['level'],
                        'balance' => $update['balance'],
                    ]);
            }
        });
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
