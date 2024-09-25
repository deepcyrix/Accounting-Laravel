<?php

namespace App\Exports\Reports\Aging;

use App\Models\Customer;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;


class PerCustomer implements FromView, ShouldAutoSize, WithColumnFormatting
{

    public $organization_id;

    public $reportDate;

    public function __construct($organization_id, $reportDate)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
    }

    /**
    * @return \Illuminate\Contracts\View\View
    */
    public function view(): View
    {
        $organization = $this->organization_id;

        $reportDate = $this->reportDate ? date('Y-m-d', strtotime($this->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate);

        $customers = Customer::where('organization_id', $this->organization_id)
            // ->search($search)
            ->with([
                'invoices' => function ($query) use ($reportDate){
                    $query->where('organization_id', $this->organization_id);
                    $query->whereHas('statusFlags', function ($q) {
                        $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                            ->where('id', function ($q) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                            });
                    });
                    $query->where(function ($query) {
                        $query->whereHas('statusFlags', function ($q) {
                            $q->where('name', 'Fully collected')
                                ->whereNotNull('tax_code_id');
                        })
                        ->orWhereDoesntHave('statusFlags', function ($q) {
                            $q->where('name', 'Fully collected');
                        });
                    });
                    $query->where('inv_date', '<=', $reportDate->copy()->toDateString());
                    $query->orderBy('due_date');
                },
            ])
            ->whereHas('invoices', function ($query) use ($reportDate) {
                $query->where('organization_id', $this->organization_id);
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                });
                $query->where(function ($query) {
                    $query->whereHas('statusFlags', function ($q) {
                        $q->where('name', 'Fully collected')
                            ->whereNotNull('tax_code_id');
                    })
                    ->orWhereDoesntHave('statusFlags', function ($q) {
                        $q->where('name', 'Fully collected');
                    });
                });
                $query->where('inv_date', '<=', $reportDate->copy()->toDateString());
                $query->orderBy('due_date');
            })
            ->get();

        $invoiceRep = Invoice::where('organization_id', $this->organization_id)
            // ->where('due_date', '<=', $reportDate)
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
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
            ->get();
        $taxCred = $invoiceRep->sum('ewt');
        $gross_amount = $invoiceRep->sum('total');
        // $unpaid_amount = $gross_amount - $invoiceRep->sum('ptd');
        $unpaid_amount = $gross_amount - $invoiceRep->flatMap(function ($invoice){
            return $invoice->histories->pluck('pivot.amount');
        })->sum();
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;
        // Clone the $reportDate to ensure it is not modified for each calculation
        $oneDayAgo = $reportDate->copy()->subDays(1);
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->where('due_date', '>=', $reportDate->copy()->toDateString())
            ->map(function ($item) {
                return $item->total - $item->histories->pluck('pivot.amount')->sum();
            })
            ->sum();
        $less_thirty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->where('due_date', '<=', $oneDayAgo->toDateString())
            ->where('due_date', '>=', $thirtyDaysAgo->toDateString())
            ->map(function ($item) {
                $amount = $item->total - $item->histories->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $thirty_sixty = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->where('due_date', '<', $thirtyDaysAgo->toDateString())
            ->where('due_date', '>=', $sixtyDaysAgo->toDateString())
            ->map(function ($item) {
                $amount = $item->total - $item->histories->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $sixty_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->where('due_date', '<', $sixtyDaysAgo->toDateString())
            ->where('due_date', '>=', $ninetyDaysAgo->toDateString())
            ->map(function ($item) {
                $amount = $item->total - $item->histories->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();
        $more_ninety = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->where('due_date', '<', $ninetyDaysAgo->toDateString())
            ->map(function ($item) {
                $amount = $item->total - $item->histories->pluck('pivot.amount')->sum();

                return $amount;
            })
            ->sum();

        $grand_total = $invoiceRep
            ->where('inv_date', '<=', $reportDate->copy()->toDateString())
            ->map(function ($item) {
                $amount = $item->total - $item->histories->pluck('pivot.amount')->sum();

                return $amount;
            })->sum();
        $grand_total = $grand_total > 0 ? max($grand_total, 1) : 0;

        return view("exports.reports.aging.per-customer", compact(
            'organization',
            'customers',
            'gross_amount',
            'unpaid_amount',
            'current',
            'less_thirty',
            'thirty_sixty',
            'sixty_ninety',
            'more_ninety',
            'grand_total'
        ));
    }

    public function columnFormats(): array
    {
        return [];
    }
}
