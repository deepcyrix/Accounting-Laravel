<?php

namespace App\Exports\Reports\RollingCash\Consolidated;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Inflows\AcknowledgementReceipt;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ExpectedAdvanceCollections implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $reportDate;

    public $period;

    public $categories;

    public $sort;

    public $direction;

    public function __construct($organization_id, $reportDate, $period, $categories, $sort = null, $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Schedule 2: Expected Advance Collections";
    }

    public function view() : View
    {
        $titleRange = getTitleRangeRolling($this->reportDate, $this->period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];
        $reportDate = $this->reportDate;

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $receipts = AcknowledgementReceipt::where('organization_id', $this->organization_id)
            ->with([
                'statusFlags' => function ($query) use ($reportDate) {
                    $query->where('created_at', '<=', $reportDate);
                }
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->whereDoesntHave('project')
            ->where('received_date', '<=', $rangeFromNow)
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Pending');
            })
            ->orderBy('received_date')
            ->get();

            // $total_amount = $queryReceipts->sum('amount');

        if ($this->sort) {
            $descending = $this->direction === 'desc';
            $receipts = $receipts->sortBy(
                fn ($record) => match ($this->sort) {
                    'code' => $record->code,
                    'purpose' => $record->purpose,
                    'receiver' => $record->receiver,
                    'received_date' => $record->received_date,
                    'amount' => $record->amount,
                    default => $record->{$this->sort} ?? null,
                },
                SORT_REGULAR,
                $descending
            )->values();
        }

        return view('exports.reports.rolling-cash.consolidated.expected-advance-collections',[
            'receipts' => $receipts
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 // Column e.g 12,0000
        ];
    }


}
