<?php

namespace App\Exports;

use App\Models\Banking\BankTransaction;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Carbon\Carbon;

class BankTransactionExport implements FromView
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

    public function view(): View
    {
        $rows = collect();
        $query = BankTransaction::query()
            ->where('organization_id', $this->organization_id)
            ->where('bank_account_id', $this->bank_account_id)
            ->whereYear('date', $this->xyear)
            ->orderBy('date', 'asc')
            ->orderBy('level', 'asc')
            ->with('bankAccount');

        $query->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        return view('exports.template', ['rows' => $rows]);
    }

    // public function query()
    // {
    //     return BankTransaction::query()
    //         ->where('organization_id', $this->organization_id)
    //         ->where('bank_account_id', $this->bank_account_id)
    //         ->orderBy('date', 'asc')
    //         ->orderBy('level', 'asc')
    //         ->with('bankAccount');
    // }

    // public function headings(): array
    // {
    //     return [
    //         'Bank Account',
    //         'Code',
    //         'Transaction Date',
    //         'Description',
    //         'Withdrawal',
    //         'Deposit',
    //         'VAT Input',
    //         'VAT Output',
    //         'Reference',
    //         'Remarks',
    //         'Balance',
    //     ];
    // }

    // public function map($transaction): array
    // {
    //     return [
    //         $transaction->bankAccount->bank_filter,
    //         $transaction->code,
    //         date('m/d/Y', strtotime($transaction->date)),
    //         $transaction->desc ?? null,
    //         $transaction->withdrawal ?? null,
    //         $transaction->deposit ?? null,
    //         $transaction->vat_input ?? null,
    //         $transaction->vat_output ?? null,
    //         $transaction->reference ?? null,
    //         $transaction->remarks ?? null,
    //         $transaction->balance ?? null,

    //     ];
    // }

    // public function fields(): array
    // {
    //     return [
    //         'bankAccount',
    //         'code',
    //         'desc',
    //         'withdrawal',
    //         'deposit',
    //         'vat_input',
    //         'vat_output',
    //         'reference',
    //         'remarks',
    //         'balance',
    //     ];
    // }
}
