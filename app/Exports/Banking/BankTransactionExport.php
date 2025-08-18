<?php

namespace App\Exports\Banking;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class BankTransactionExport implements WithMultipleSheets
{
    use Exportable;

    public $bank_account_id;

    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;

    public $transaction_type;

    public $trans_amt_max;

    public $trans_amt_min;

    public $recon_status;

    public $with_remarks;

    public $with_sourceDoc;

    public function __construct(
        int $bank_account_id,
        $organization_id,
        $search,
        string $transaction_type,
        $startDate,
        $endDate,
        $trans_amt_max,
        $trans_amt_min,
        $recon_status,
        $with_remarks,
        $with_sourceDoc
    )
    {
        $this->bank_account_id = $bank_account_id;
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->transaction_type = $transaction_type;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->trans_amt_max = $trans_amt_max;
        $this->trans_amt_min = $trans_amt_min;
        $this->recon_status = $recon_status;
        $this->with_remarks = $with_remarks;
        $this->with_sourceDoc = $with_sourceDoc;
    }

    public function sheets(): array
    {
        return [
            'Bank Transactions' => new BankTransactionPerEntry(
            $this->bank_account_id,
            $this->organization_id,
            $this->search,
            $this->transaction_type,
            $this->startDate,
            $this->endDate,
            $this->trans_amt_max,
            $this->trans_amt_min,
            $this->recon_status,
            $this->with_remarks,
            $this->with_sourceDoc,
            ),

            'Bank Recons Entries' => new BankTransactionPerRecon(
                $this->bank_account_id,
                $this->organization_id,
                $this->search,
                $this->transaction_type,
                $this->startDate,
                $this->endDate,
                $this->trans_amt_max,
                $this->trans_amt_min,
                $this->recon_status,
                $this->with_remarks,
                $this->with_sourceDoc,
            ),
        ];
    }
}
