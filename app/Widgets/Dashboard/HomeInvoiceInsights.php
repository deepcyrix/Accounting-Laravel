<?php

namespace App\Widgets\Dashboard;

use App\Models\Inflows\Invoice;
use App\Services\Reports\ArAgingReport\DetailedService;
use Arrilot\Widgets\AbstractWidget;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HomeInvoiceInsights extends AbstractWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */

    public function run()
    {
        $today = Carbon::today();
        $oneDayAgo = Carbon::today()->subDays(1);
        $thirtyDaysAgo = Carbon::today()->subDays(30);
        $sixtyDaysAgo = Carbon::today()->subDays(60);
        $ninetyDaysAgo = Carbon::today()->subDays(90);

        DB::statement("SET sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''));");
        $query = Invoice::organizationWide()
            ->with([
                'customer',
                'histories',
                'statusFlags' => function ($query) use ($today) {
                    $query->where('created_at', '<=', $today);
                }
            ])
            ->withSum(['histories as paid_amount' => function ($query) use ($today) {
                $query->where('date', '<=', $today);
            }], 'collection_history_invoice.amount')
            ->withSum(['statusFlags as tax_on_hand' => function ($query) use ($today) {
                $query->where('name', 'Tax certificate on-hand')
                    ->where('created_at', '<=', $today);
            }], 'invoices.ewt')
            ->withSum(['debitNotes as total_decrease' => function($query) use($today){
                $query->where('amount_type', 'decrease');
                $query->where('date', '<=', $today);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->withSum(['debitNotes as total_increase' => function($query) use($today){
                $query->where('amount_type', 'increase');
                $query->where('date', '<=', $today);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->where('inv_date', '<=', $today->copy())
            ->sortable()
            ->where(function ($query) use ($today) {
                // Regular invoices with the allowed statuses
                $query->whereHas('statusFlags', function ($q) use($today) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                })
                // OR invoices with "Tax certificate on-hand" regardless of when that status was created
                ->orWhereHas('statusFlags', function ($q) use($today) {
                    $q->where('name', 'Tax certificate on-hand')
                        ->where('id', function ($q) use($today) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.created_at', '>=', $today)
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                });
            })
            ->orderBy('due_date')
            ->groupBy('invoices.id', 'invoices.code');
        
        $detailedService = new DetailedService();
        // $invoiceRep = $query
        //     ->get();
        $invoiceRep = $detailedService->sortAndPaginate($query, false, $today);
        $countAllInvoices = Invoice::organizationWide()->count();
        $countInvoices = $invoiceRep->count();
        $countPaidInvoices = Invoice::organizationWide()
            ->withSum(['histories as paid_amount' => function ($query) use ($today) {
                $query->where('date', '<=', $today);
            }], 'collection_history_invoice.amount')
            ->having('paid_amount', '>', 0)
            ->count();

        $taxCredOnHand = $invoiceRep->sum('tax_on_hand');

        $taxCredReceivalble = $invoiceRep->filter(function ($invoice) {
            return $invoice->tax_code_id !== null && $invoice->tax_on_hand == 0;
        })->sum('ewt');
        $gross_amount = $invoiceRep->sum('adjusted_total');
        $total_collected_receivable = $invoiceRep->sum('paid_amount');
        $unpaid_amount = $gross_amount - $total_collected_receivable - $taxCredOnHand;
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;
        $total_cash_balance = $unpaid_amount - $taxCredReceivalble;

        $current = $invoiceRep
            ->where('inv_date', '<=', $today->copy())
            ->where('due_date', '>=', $today->startOfDay()->copy())
            ->map(function ($item) use ($today) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $today->copy())
                    ->sum('pivot.amount');

                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('created_at', '<=', $today)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
    
            return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $less_thirty = $invoiceRep
            ->where('inv_date', '<=', $today->copy())
            ->where('due_date', '<=', $oneDayAgo)
            ->where('due_date', '>=', $thirtyDaysAgo)
            ->map(function ($item) use ($today) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $today->copy())
                    ->sum('pivot.amount');
    
                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('created_at', '<=', $today)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $thirty_sixty = $invoiceRep
            ->where('inv_date', '<=', $today->copy())
            ->where('due_date', '<', $thirtyDaysAgo)
            ->where('due_date', '>=', $sixtyDaysAgo)
            ->map(function ($item) use ($today) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $today->copy())
                    ->sum('pivot.amount');
    
                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('created_at', '<=', $today)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $sixty_ninety = $invoiceRep
            ->where('inv_date', '<=', $today->copy())
            ->where('due_date', '<', $sixtyDaysAgo)
            ->where('due_date', '>=', $ninetyDaysAgo)
            ->map(function ($item) use ($today) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $today->copy())
                    ->sum('pivot.amount');
    
                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('created_at', '<=', $today)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        $more_ninety = $invoiceRep
            ->where('inv_date', '<=', $today->copy())
            ->where('due_date', '<', $ninetyDaysAgo)
            ->map(function ($item) use ($today) {
                $allocatedAmount = $item->histories
                    ->where('date', '<=', $today->copy())
                    ->sum('pivot.amount');
    
                $remainingAmount = $item->adjusted_total - $allocatedAmount;
                $taxOnHand = $item->statusFlags->where('created_at', '<=', $today)->contains('name', 'Tax certificate on-hand') ? $item->ewt : 0;
        
                return $remainingAmount - $taxOnHand;
            })
            ->sum();
        DB::statement("SET sql_mode=(SELECT CONCAT(@@sql_mode, ',ONLY_FULL_GROUP_BY'));");

        return view('widgets.dashboard.home_invoice_insights', [
            'gross_amount' => $gross_amount,
            'unpaid_amount' => $unpaid_amount,
            'current' => $current,
            'less_thirty' => $less_thirty,
            'thirty_sixty' => $thirty_sixty,
            'sixty_ninety' => $sixty_ninety,
            'more_ninety' => $more_ninety,
            'ninetyDaysAgo' => $ninetyDaysAgo,
            'today' => $today,
            'taxCredReceivalble' => $taxCredReceivalble,
            'total_collected_receivable' => $total_collected_receivable,
            'total_cash_balance' => $total_cash_balance,
            'countInvoices' => $countInvoices,
            'countPaidInvoices' => $countPaidInvoices,
            'countAllInvoices' => $countAllInvoices

        ]);
    }
}
