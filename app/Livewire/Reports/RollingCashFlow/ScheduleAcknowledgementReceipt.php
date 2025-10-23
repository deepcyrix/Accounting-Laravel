<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Helpers\CollectionHelper;
use App\Models\Core\Category;
use App\Models\Inflows\AcknowledgementReceipt;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ScheduleAcknowledgementReceipt extends Component
{

    use WithPagination;
    use WithoutUrlPagination;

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
}
