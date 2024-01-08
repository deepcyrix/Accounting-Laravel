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

        $bankTransaction = BankTransaction::organizationWide()
            ->where('code', '=', $row['bank_code'])->first();

        if ($bankTransaction) {
            $bankTransaction->date = $row['transaction_date'];
            $bankTransaction->desc = $row['description'];
            $bankTransaction->withdrawal = intval($row['withdrawal']) ?? null;
            $bankTransaction->deposit = intval($row['deposit']) ?? null;
            $bankTransaction->balance = $row['balance'];
            $bankTransaction->vat_input = $row['VAT Input'] != null ? $row['vat_input'] : null;
            $bankTransaction->vat_output = $row['VAT Output'] != null ? $row['vat_output'] : null;
            $bankTransaction->remarks = $row['remarks'];
            $bankTransaction->reference = $row['reference'];
            $bankTransaction->bank_account_id = $this->bank_account_id;
            // $bankTransaction->source_doc = $row['Source Doc'];
            $bankTransaction->creator_id = $this->creator_id;
            $bankTransaction->save();
        }
        else{
            $bankTransaction = new BankTransaction([
                'date' => $row['transaction_date'],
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
