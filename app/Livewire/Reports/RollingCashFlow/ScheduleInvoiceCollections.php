<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Helpers\CollectionHelper;
use App\Models\Inflows\Invoice;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ScheduleInvoiceCollections extends Component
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
        $project_id = $this->project_id ?? null;

        $queryInvoices = Invoice::organizationWide()
            ->with([
                'customer',
                'histories',
                'invoiceItems',
                'project',
                'statusFlags' => function ($query) use ($reportDate) {
                    $query->where('created_at', '<=', $reportDate);
                }
            ])
            ->when($project_id, function($query) use($project_id) {
                $query->where('project_id', $project_id);
            })
            ->where('due_date', '<=', $this->endRangeFromNow)
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Sent to client', 'Partially collected'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                    });
            })
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected')
                        ->whereNotNull('tax_code_id');
                })
                ->orWhereDoesntHave('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected');
                });
            })
            ->withSum(['histories as total_paid' => function($query){

            }], 'collection_history_invoice.amount')
            ->orderBy('due_date')
            ->get()
            ->map(function($query){
                $query->grand_total =  $query->total - ($query->total_paid + $query->ewt);

                return $query;
            });
        $total_expected_collections = $queryInvoices->sum('grand_total');

        if ($this->isPaginated) {
            $invoices = CollectionHelper::paginate($queryInvoices, 50);
        }
        else {
            $invoices = $queryInvoices;
        }

        return view('livewire.reports.rolling-cash-flow.schedule-invoice-collections', [
            'invoices' => $invoices,
            'total_expected_collections' => $total_expected_collections,
            'isPaginated' => $this->isPaginated,
        ]);
    }
}
