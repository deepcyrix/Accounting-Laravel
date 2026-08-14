<?php

namespace App\Exports\Reports\CashPosition;

use App\Models\Banking\BankAccount;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AsOfDateReportExport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $reportDate;

    public $balanceStatus;

    public $sort;

    public $direction;

    public function __construct($organization_id, $reportDate, $balanceStatus, $sort = null, $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate ?? date('Y-m-d');
        $this->balanceStatus = $balanceStatus;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        $date = date('M d Y', strtotime($this->reportDate));
        return "Cash Position Report Summary ($date)";
    }

    public function view(): View
    {
        $bankAccounts = BankAccount::where('organization_id', $this->organization_id)
            ->with('transactions')
            ->get();
        
        $totalBalances = [
            'total' => 0,
            'status' => 'reconciled'
        ];
        $statuses = collect();
        $reportDate = Carbon::parse($this->reportDate)->format('Y-m-d');
        $balanceStatus = $this->balanceStatus;
        foreach ($bankAccounts as $ba) {
            $opening_date = Carbon::parse($ba->opening_date);
            // Initialize the account status as reconciled
            $accountReconciled = true;
            $transaction = $ba->transactions()
                // ->whereBetween('date', [$startDate, $endDate])
                ->where('date','<=', $reportDate)
                ->orderByDesc('date')
                ->when($balanceStatus, function($query) use($balanceStatus){
                    $query->where('recon_status', 'reconciled');
                })
                ->orderByDesc('level')
                ->first();
            if ($transaction) {
                if ($ba->currency->iso_code == "PHP") {
                    $balance = $transaction->balance;
                } else {
                    $balance = $transaction->balance_converted_to_php;
                }
                
                $status = $transaction->recon_status;
                if ($status === 'unreconciled') {
                    $accountReconciled = false;
                }
                
            } elseif ($opening_date->lessThanOrEqualTo(Carbon::parse($reportDate))) {
                if ($ba->currency->iso_code == "PHP") {
                    $balance = $ba->opening_balance;
                } else {
                    $balance = $ba->opening_balance_converted_to_php;
                }
                
                $status = 'beginning';
            } 
            else {
                $balance = 0;
                $status = null;
            }

            $dayBalances[$ba->id] = [
                'balance' => $balance,
                'status' => $status,
                'account_status' => $accountReconciled ? 'reconciled' : 'unreconciled'
            ];
            $statuses->push($status);
            $totalBalances['total'] += $balance;

        }
        $containsUnrecon = $statuses->contains(fn($status) => in_array($status, ['unreconciled']));
        $totalBalances['status'] = $containsUnrecon ? 'unreconciled' : 'reconciled';

        $descending = $this->direction === 'desc';
        if ($this->sort === 'balance') {
            $bankAccounts = $bankAccounts->sortBy(fn($ba) => (float) ($dayBalances[$ba->id]['balance'] ?? 0), SORT_REGULAR, $descending)->values();
        } elseif ($this->sort === 'purpose') {
            $bankAccounts = $bankAccounts->sortBy(fn($ba) => strtolower($ba->description ?? ''), SORT_REGULAR, $descending)->values();
        } elseif ($this->sort === 'bank_account') {
            $bankAccounts = $bankAccounts->sortBy(fn($ba) => strtolower($ba->bank_filter ?? ''), SORT_REGULAR, $descending)->values();
        }

        return view('exports.reports.cash-positions.as-of-dates', [
            'bankAccounts' => $bankAccounts,
            'dayBalances' => $dayBalances,
            'totalBalances' => $totalBalances,
            'reportDate' => $reportDate
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }
}
