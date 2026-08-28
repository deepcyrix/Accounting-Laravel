<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Helpers\CollectionHelper;
use App\Livewire\Reports\RollingCashFlow\Concerns\SortsScheduleRecords;
use App\Models\Core\Category;
use App\Models\Inflows\AcknowledgementReceipt;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ScheduleAcknowledgementReceipt extends Component
{

    use WithPagination;
    use WithoutUrlPagination;
    use SortsScheduleRecords;

    public $sortBy = 'received_date';

    protected $queryString = [
        'sortBy' => ['as' => 'sched_ar_sort', 'except' => 'received_date'],
        'sortDirection' => ['as' => 'sched_ar_direction', 'except' => 'asc'],
    ];

    public $date;
    public $endRangeFromNow;
    public $project_id;
    public $isPaginated;
    public $categories;

    public function mount($date, $endRangeFromNow, $project_id = null, $isPaginated = true, $categories = [])
    {
        $this->date = $date;
        $this->endRangeFromNow = $endRangeFromNow;
        $this->project_id = $project_id;
        $this->isPaginated = $isPaginated;
        $this->categories = $categories;
    }

    public function render()
    {

        $reportDate = $this->date ?
            date('Y-m-d', strtotime($this->date)) : date('Y-m-d');
        $project_id = $this->project_id ?? null;

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $queryReceipts = AcknowledgementReceipt::organizationWide()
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
            ->where('received_date', '<=', $this->endRangeFromNow)
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Pending');
            })
            ->orderBy('received_date')
            ->get();

        $total_amount = $queryReceipts->sum('amount');

        $queryReceipts = $this->applySort($queryReceipts);

        if ($this->isPaginated) {
            $receipts = CollectionHelper::paginate($queryReceipts, 50);
        }
        else {
            $receipts = $queryReceipts;
        }

        return view('livewire.reports.rolling-cash-flow.schedule-acknowledgement-receipt', [
            'receipts' => $receipts,
            'total_amount' => $total_amount,
            'isPaginated' => $this->isPaginated,
        ]);
    }

    public function sortValue($record, $column)
    {
        return match ($column) {
            'code' => $record->code,
            'purpose' => $record->purpose,
            'receiver' => $record->receiver,
            'received_date' => $record->received_date,
            'amount' => $record->amount,
            default => $record->{$column} ?? null,
        };
    }
}
