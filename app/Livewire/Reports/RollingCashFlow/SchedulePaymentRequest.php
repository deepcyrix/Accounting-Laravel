<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Helpers\CollectionHelper;
use App\Livewire\Reports\RollingCashFlow\Concerns\SortsScheduleRecords;
use App\Models\Core\Category;
use App\Models\Outflows\PaymentRequest;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class SchedulePaymentRequest extends Component
{
    use WithPagination;
    use WithoutUrlPagination;
    use SortsScheduleRecords;

    public $sortBy = 'req_payment_date';

    protected $queryString = [
        'sortBy' => ['as' => 'sched_pr_sort', 'except' => 'req_payment_date'],
        'sortDirection' => ['as' => 'sched_pr_direction', 'except' => 'asc'],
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

    public function sortValue($record, $column)
    {
        return match ($column) {
            'project' => $record->project?->name,
            'payee' => $record->payee?->entry,
            'code' => $record->code,
            'purpose' => $record->purpose,
            'req_payment_date' => $record->req_payment_date,
            'amount' => $record->total_amt,
            default => $record->{$column} ?? null,
        };
    }

    public function render()
    {
        $reportDate = $this->date ?
            date('Y-m-d', strtotime($this->date)) : date('Y-m-d');
        $project_id = $this->project_id;

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $queryPaymentRequests = PaymentRequest::organizationWide()
            ->with([
                'project',
                'payee'
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->when($project_id, function($query) use($project_id) {
                $query->where('project_id', $project_id);
            })
            ->where('req_payment_date', '<=', $this->endRangeFromNow)
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Approved','Uploaded PDF'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->orderBy('req_payment_date')
            ->get()
            ;

        $total_amount = $queryPaymentRequests->sum('total_amt');

        $queryPaymentRequests = $this->applySort($queryPaymentRequests);

        if ($this->isPaginated) {
            $paymentRequests = CollectionHelper::paginate($queryPaymentRequests, 50);
        }
        else {
            $paymentRequests = $queryPaymentRequests;
        }


        return view('livewire.reports.rolling-cash-flow.schedule-payment-request',[
            'paymentRequests' => $paymentRequests,
            'total_amount' => $total_amount,
            'isPaginated' => $this->isPaginated,
        ]);
    }
}
