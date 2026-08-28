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

class SummaryReportExport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $balanceStatus;

    public $dateRanges;

    public $sort;

    public $direction;

    public function __construct($organization_id, $startDate, $endDate, $period, $balanceStatus, $sort = null, $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->balanceStatus = $balanceStatus;
        $this->sort = $sort;
        $this->direction = $direction;
    }
    public function title(): string
    {
        $period = ucfirst($this->period);
        return "Cash Position Report Summary ($period)";
    }

    public function view(): View
    {
        $period = $this->period ? strtolower($this->period) : 'daily';
        $start_date = date('Y-m-d', strtotime($this->startDate ?? '-6 days'));
        $end_date = date('Y-m-d', strtotime($this->endDate ?? 'now'));
        $balanceStatus = $this->balanceStatus == 'reconciled' ? 'reconciled' : null;
        $dateRanges = getDateRange($period, $start_date, $end_date);
        $endOfRanges = $dateRanges['end'];
        $this->dateRanges = $endOfRanges;

        $bankAccounts = BankAccount::where('organization_id', $this->organization_id)
            ->with('transactions')
            ->get();

        foreach ($dateRanges['start'] as $index => $startDate) {
            $endDate = $dateRanges['end'][$index];
            $previous_start_date =  $index === 0 ? $startDate : $dateRanges['start'][$index - 1];
            $previous_end_date =  $index === 0 ? $endDate : $dateRanges['end'][$index - 1];
            $totalBalances["$endDate"] = [
                'total' => 0,
                'status' => 'reconciled'
            ];
            $statuses = collect();
            foreach ($bankAccounts as $ba) {
                $opening_date = Carbon::parse($ba->opening_date);
                // Initialize the account status as reconciled
                $accountReconciled = true;
                $transaction = $ba->transactions()
                    ->whereBetween('date', [$startDate, $endDate])
                    ->orderByDesc('date')
                    ->when($balanceStatus, function($query) use($balanceStatus){
                        $query->where('recon_status', 'reconciled');
                    })
                    ->orderByDesc('level')
                    ->first();

                if ($transaction) {
                    if ($ba->currency->iso_code === "PHP") {
                        $balance = $transaction->balance;
                    }
                    else {
                        $balance = $transaction->balance_converted_to_php;
                    }
                    $status = $transaction->recon_status;
                    if ($status === 'unreconciled') {
                        $accountReconciled = false;
                    }
                    
                } elseif ($opening_date->between(Carbon::parse($startDate), Carbon::parse($endDate))) {
                    if ($ba->currency->iso_code === "PHP") {
                        $balance = $ba->opening_balance;
                    } else {
                        $balance = $ba->opening_balance_converted_to_php;
                    }
                    $status = 'beginning';
                } 
                else {
                    $balance = 0;
                    $previous_transaction = $ba->transactions()
                        ->where('date','<=' ,$previous_end_date)
                        ->orderByDesc('date')
                        ->when($balanceStatus, function($query) use($balanceStatus){
                            $query->where('recon_status', 'reconciled');
                        })
                        ->orderByDesc('level')
                        ->first();
                    
                    if ($previous_transaction) {
                        if ($ba->currency->iso_code === "PHP") {
                            $balance = $previous_transaction->balance;
                        }
                        else {
                            $balance = $previous_transaction->balance_converted_to_php;
                        }
                        $status = $previous_transaction->recon_status;
                        if ($status === 'unreconciled') {
                            $accountReconciled = false;
                        }
                    } elseif($opening_date->lessThanOrEqualTo(Carbon::parse($previous_end_date))) {
                        if ($ba->currency->iso_code === "PHP") {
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
                }
        
                // Store the balance in the format "start - end" as the key
                $dayBalances["$endDate"][$ba->id] = [
                    'balance' => $balance,
                    'status' => $status,
                    'account_status' => $accountReconciled ? 'reconciled' : 'unreconciled'
                ];
                
                $statuses->push($status);
                // $effectiveBalance = $balance !== 0 ? $balance : ($previous_balance ?? 0);
                $totalBalances["$endDate"]['total'] += $balance;
            }
            $containsUnrecon = $statuses->contains(fn($status) => in_array($status, ['unreconciled']));
            $totalBalances["$endDate"]['status'] = $containsUnrecon ? 'unreconciled' : 'reconciled';
        }

        $descending = $this->direction === 'desc';
        if ($this->sort && isset($dayBalances[$this->sort])) {
            $bankAccounts = $bankAccounts->sortBy(fn($ba) => (float) ($dayBalances[$this->sort][$ba->id]['balance'] ?? 0), SORT_REGULAR, $descending)->values();
        } elseif ($this->sort === 'purpose') {
            $bankAccounts = $bankAccounts->sortBy(fn($ba) => strtolower($ba->description ?? ''), SORT_REGULAR, $descending)->values();
        } elseif ($this->sort === 'bank_account') {
            $bankAccounts = $bankAccounts->sortBy(fn($ba) => strtolower($ba->bank_filter ?? ''), SORT_REGULAR, $descending)->values();
        }

        return view('exports.reports.cash-positions.summaries', [
            'endOfRanges' => $endOfRanges, 
            'bankAccounts' => $bankAccounts, 
            'period' => $period, 
            'dayBalances' => $dayBalances, 
            'totalBalances' => $totalBalances,
            'start_date' => $start_date,
            'end_date' => $end_date
        ]);
    }

    // public function columnFormats(): array
    // {
    //     return [];
    // }

    public function columnFormats(): array
    {
        $columns = [];
        $startColumn = 'B'; // Define the starting column
        $dateRangesCount = count($this->dateRanges); // Ensure $dateRanges is available

        // Convert startColumn letter to index
        $startIndex = $this->getColumnIndex($startColumn); 

        for ($i = 0; $i < $dateRangesCount; $i++) {
            $column = $this->getColumnFromIndex($startIndex + $i); 
            $columns[$column] = NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1; // 12,000.00
        }

        // Add formatting for an extra column (e.g., totals) after all date range columns
        $extraColumn = $this->getColumnFromIndex($startIndex + $dateRangesCount);
        $columns[$extraColumn] = NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1;

        return $columns;
    }

    /**
     * Helper function to get column letter from index.
     */
    private function getColumnFromIndex(int $index): string
    {
        $letters = '';
        while ($index > 0) {
            $index--;
            $letters = chr(65 + ($index % 26)) . $letters;
            $index = (int)($index / 26);
        }
        return $letters;
    }

    /**
     * Helper function to get column index from letter (e.g., "F" → 6).
     */
    private function getColumnIndex(string $letter): int
    {
        $index = 0;
        $length = strlen($letter);
        for ($i = 0; $i < $length; $i++) {
            $index = $index * 26 + (ord($letter[$i]) - 64);
        }
        return $index;
    }
}
