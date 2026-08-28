<?php

namespace App\Exports\Reports\RollingCash\Consolidated;

use App\Models\Banking\BankAccount;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CashPosition implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{

    public $organization_id;

    public $reportDate;

    public $period;

    public $sort;

    public $direction;

    public function __construct($organization_id, $reportDate, $period, $sort = null, $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Cash Position Report";
    }


    public function view(): View
    {
        $titleRange = getTitleRangeRolling($this->reportDate, $this->period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];

        $bankAccounts = BankAccount::where('organization_id', $this->organization_id)
            ->with('transactions')
            // ->whereHas('transactions', function($query) {
            //     // $query->where('recon_status', 'reconciled');
            // })
            ->get();


        $descending = $this->direction === 'desc';
        if ($this->sort === 'purpose') {
            $bankAccounts = $bankAccounts->sortBy(fn($ba) => strtolower($ba->description ?? ''), SORT_REGULAR, $descending)->values();
        } elseif ($this->sort === 'bank_account') {
            $bankAccounts = $bankAccounts->sortBy(fn($ba) => strtolower($ba->bank_filter ?? ''), SORT_REGULAR, $descending)->values();
        } elseif ($this->sort && strtotime($this->sort) !== false) {
            $bankAccounts = $bankAccounts->sortBy(fn($ba) => (float) $ba->getPreviousBalanceAttribute($this->sort), SORT_REGULAR, $descending)->values();
        }


        return view('exports.reports.rolling-cash.consolidated.cash-position',[
            'titleRange' => $titleRange,
            'rangeBefore' => $rangeBefore,
            'rangeFromNow' => $rangeFromNow,
            'bankAccounts' => $bankAccounts,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }


}
