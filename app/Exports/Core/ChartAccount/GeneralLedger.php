<?php

namespace App\Exports\Core\ChartAccount;

use App\Models\Core\Category;
use App\Models\Core\ChartAccount;
use App\Services\Core\ChartAccount\QueryService;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class GeneralLedger implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{

    public $organization_id;
    public $cipher;
    public $period_range;
    public $search;
    public $categories;

    public function __construct($organization_id, $cipher, $period_range, $search, $categories = [])
    {
        $this->organization_id = $organization_id;
        $this->cipher = $cipher;
        $this->period_range = $period_range;
        $this->search = $search;
        $this->categories = $categories;
    }

    public function title(): string
    {
        $decipher = decrypt($this->cipher);
        $account = ChartAccount::where('code', $decipher)
            ->with([
                'ancestors',
                'journalEntryLines' => function($query) {
                    $query->whereHas('journalEntry', function($journal_query) {
                        $journal_query->whereHas('latestStatus', function($status_query) {
                            $status_query->where('name', 'Posted');
                        });
                    });
                },
            ])
            ->where('organization_id', $this->organization_id)
            ->first();

        return "General Ledger - {$account->label_name}";
    }

    public function view(): \Illuminate\Contracts\View\View
    {
        $decipher = decrypt($this->cipher);
        // ==========================================================
        // Filter Request
        // ==========================================================
        if ($this->period_range) {
            [$start, $end] = explode(' - ', $this->period_range);

            $start = Carbon::parse($start);
            $end   = Carbon::parse($end);
        } else {
            // Default = This Month
            $start = now()->startOfMonth();
            $end   = now()->endOfMonth();

        }

        $search = $this->search ?? '';

        $encryptedIds = $this->categories;
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();
        
        $account = ChartAccount::where('code', $decipher)
            ->with([
                'ancestors',
                'journalEntryLines' => function($query) {
                    $query->whereHas('journalEntry', function($journal_query) {
                        $journal_query->whereHas('latestStatus', function($status_query) {
                            $status_query->where('name', 'Posted');
                        });
                    });
                },
            ])
            ->where('organization_id', $this->organization_id)
            ->first();

        $prepareQuery = new QueryService();
        $totals = $prepareQuery->prepareShowData(
            organization_id: $this->organization_id,
            account: $account,
            startDate: $start,
            endDate: $end,
            search: $search,
            allCategoryIds: $allCategoryIds
        );

        return view('exports.core.chart-accounts.general-ledger', array_merge([
            'account' => $account,
            'startDate' => $start,
            'endDate' => $end,
        ],$totals));
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'G' => '#,##0.00;(#,##0.00)', // Column e.g positive 12,000.00, negative (12,000.00)
        ];
    }
}
