<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Helpers\CollectionHelper;
use App\Livewire\Reports\RollingCashFlow\Concerns\SortsScheduleRecords;
use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ScheduleInvoiceCollections extends Component
{
    use WithPagination;
    use WithoutUrlPagination;
    use SortsScheduleRecords;

    public $sortBy = 'due_date';

    protected $queryString = [
        'sortBy' => ['as' => 'sched_invoice_sort', 'except' => 'due_date'],
        'sortDirection' => ['as' => 'sched_invoice_direction', 'except' => 'asc'],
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
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->when($project_id, function($query) use($project_id) {
                $query->where('project_id', $project_id);
            })
            ->where('due_date', '<=', $this->endRangeFromNow)
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                })
                    ->orWhere(function ($q) {
                        $q->whereHas('statusFlags', function ($q) {
                            $q->where('name', 'Tax certificate on-hand')
                                ->where('id', function ($q) {
                                    $q->selectRaw('MAX(id)')
                                        ->from('status_flags')
                                        ->whereColumn('flaggable_id', 'invoices.id')
                                        ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                                });
                        })
                            ->whereHas('statusFlags', function ($q) {
                                $q->where('name', 'Partially collected');
                            })
                            ->whereDoesntHave('statusFlags', function ($q) {
                                $q->where('name', 'Fully collected');
                            });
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

        $queryInvoices = $this->applySort($queryInvoices);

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

    public function sortValue($record, $column)
    {
        return match ($column) {
            'project' => $record->project?->name,
            'customer' => $record->customer?->entry,
            'code' => $record->code,
            'description' => $record->invoiceItems->first()?->description,
            'category' => kebabToWords($record->category),
            'due_date' => $record->due_date,
            'amount' => $record->total - $record->histories->sum('amount') - $record->ewt,
            default => $record->{$column} ?? null,
        };
    }
}
