<?php

namespace App\Imports;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Banking\BankBalance;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Carbon\Carbon;

class BankTransactionImport implements ToModel, WithHeadingRow, WithChunkReading
{
    public $bank_account_id;
    public $organization_id;
    public $creator_id;

    public function __construct($bank_account_id,$organization_id,$creator_id)
    {
        // $this->users = User::all(['id', 'name'])->pluck('id', 'name');
        $this->bank_account_id = $bank_account_id;
        $this->organization_id = $organization_id;
        $this->creator_id = $creator_id;
    }

    public function model(array $row)
    {
        $bankAccount = BankAccount::find($this->bank_account_id);
        if (isset($row['bank_account']) && $row['bank_account'] !== $bankAccount->bank_filter) {
            return null; // Skip this row (ignore it)
        }

        $bankTransaction = BankTransaction::where('organization_id', $this->organization_id)
            ->where('code', '=', $row['code'])->first();

        if (is_numeric($row['transaction_date'])) {
            //Converts Numeric into date
            $requestDate = Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['transaction_date']));
        } else {
            // Assuming it's a string date representation
            $requestDate = Carbon::parse($row['transaction_date']);
        }

        $runningEntry = BankBalance::accountWide($this->bank_account_id)
            ->dateWide($requestDate) //get runing entry by date
            ->whereStatus('running')->latest()->first();
        $confirmedEntry = BankBalance::accountWide($this->bank_account_id)
            ->dateWide($requestDate) //get runing entry by date
            ->whereStatus('confirmed')->latest()->first();

        if ($confirmedEntry) {
            //case: balance for date has been confirmed, abort new transaction entry for this date
            return null; // Skip this row (ignore it)
        }

        if (!$runningEntry) {
            BankBalance::updateOrCreate(
                [
                    'date' => $requestDate ?? '',
                    'status' => 'running' ?? '',
                ],
                [
                    'organization_id' => $this->organization_id,
                    'bank_account_id' => $bankAccount->id,
                    'date' => $requestDate,
                    'balance' => $row['balance'],
                    'status' => 'running',
                    'remarks' => 'Running Balance',
                ]
            );
        }

        if ($bankTransaction) {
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
            $bankTransaction->save();
        }
        else{
            $bankTransaction = new BankTransaction([
                'date' => $requestDate,
                'desc' => $row['description'],
                'withdrawal' => $row['withdrawal'],
                'deposit' => $row['deposit'],
                'vat_input' => $row['vat_input'],
                'vat_output' => $row['vat_output'],
                'reference' => $row['reference'],
                'remarks' => $row['remarks'],
                'balance' => $row['balance'],
                // 'bank_account_id' => $this->users[$row['user']]
                'bank_account_id' => $this->bank_account_id,
                'creator_id' => $this->creator_id
            ]);
        }
        return $bankTransaction;
    }

    public function chunkSize(): int
    {
        return 5000;
    }
}
