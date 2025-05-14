<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Helpers\CollectionHelper;
use App\Models\Outflows\PaymentRequest;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class SchedulePaymentRequest extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $date;
    public $endRangeFromNow;
    public $project_id;
    public $isPaginated;

    public function mount($date, $endRangeFromNow, $project_id = null, $isPaginated = true)
    {
        $this->date = $date;
        $this->endRangeFromNow = $endRangeFromNow;
        $this->project_id = $project_id;
        $this->isPaginated = $isPaginated;
    }

    public function render()
    {
        $reportDate = $this->date ?
            date('Y-m-d', strtotime($this->date)) : date('Y-m-d');
        $project_id = $this->project_id;

        $queryPaymentRequests = PaymentRequest::organizationWide()
            ->with([
                'project',
                'payee'
            ])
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
