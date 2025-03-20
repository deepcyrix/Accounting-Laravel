<?php

namespace App\Livewire\Reports\CwtSummary;

use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On; 
use Livewire\Component;

class CustomerBreakdown extends Component
{
    public $customer_id;
    public $startDate = null; // Default value
    public $endDate = null;   // Default value
    public $invoices = [];
    public $loaded = false;

    public function mount($customer_id, $startDate = null, $endDate = null)
    {
        $this->customer_id = $customer_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    #[On('loadBreakdown.{customer_id}')]
    public function loadBreakdown($customer_id, $startDate, $endDate)
    {
        $this->customer_id = $customer_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->fetchData();
    }

    private function fetchData()
    {
        $timeStampStart = Carbon::parse($this->startDate ?? '-6 days')->startOfDay();
        $timeStampEnd = Carbon::parse($this->endDate ?? 'now')->endOfDay();

        DB::statement("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");
        $customer = Customer::where('id', $this->customer_id)
            ->with(['invoices' => function ($query) use ($timeStampStart, $timeStampEnd) {
                $query->organizationWide();
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected','Fully collected', 'Tax certificate on-hand'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                });
                $query->whereNotNull('tax_code_id');
                $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
                $query->withCount(['statusFlags as total_fully_collected' => function ($q) use ($timeStampEnd) {
                    $q->whereNotExists(function ($statusQuery) use ($timeStampEnd) {
                        $statusQuery->select('id')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice')
                            ->where('created_at', '<=', $timeStampEnd)
                            ->where('name', 'Tax certificate on-hand')
                            ->where('id', function ($q) use ($timeStampEnd) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice')
                                    ->where('created_at', '<=', $timeStampEnd);
                            });
                    });
                }]);
                $query->withCount(['statusFlags as total_tax_cert_on_hand' => function ($q) use($timeStampEnd) {
                    $q->where('created_at', '<=', $timeStampEnd);
                    $q->whereIn('name', ['Tax certificate on-hand'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                }], 'id');
                $query->groupBy('code');
            }])
            ->first();
        DB::statement("SET sql_mode=(SELECT CONCAT(@@sql_mode, ',ONLY_FULL_GROUP_BY'));");

        $this->invoices = $customer?->invoices ?? [];

    }

    public function render()
    {
        return view('livewire.reports.cwt-summary.customer-breakdown', [
            'invoices' => $this->invoices,
        ]);
    }
}

