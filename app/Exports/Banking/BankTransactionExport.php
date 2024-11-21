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

    public $xyear;

    public function __construct(int $bank_account_id, $organization_id, $xyear = null)
    {
        $this->bank_account_id = $bank_account_id;
        $this->organization_id = $organization_id;
        $this->xyear = $xyear ?? Carbon::now()->year;
    }

    public function sheets(): array
    {
        $sheets = [];

        $sheets['Bank Transactions'] = new BankTransactionPerEntry(
            $this->bank_account_id,
            $this->organization_id,
            $this->xyear,
        );

        $sheets['Bank Recons Entries'] = new BankTransactionPerRecon(
            $this->bank_account_id,
            $this->organization_id,
            $this->xyear,
        );

        return $sheets;
    }
}
