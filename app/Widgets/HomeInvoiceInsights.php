<?php

namespace App\Widgets;

use App\Models\Inflows\Invoice;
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
        $today = Carbon::today()->toDateString();
        $oneDayAgo = Carbon::today()->subDays(1)->toDateString();
        $thirtyDaysAgo = Carbon::today()->subDays(30)->toDateString();
        $sixtyDaysAgo = Carbon::today()->subDays(60)->toDateString();
        $ninetyDaysAgo = Carbon::today()->subDays(90)->toDateString();

        $latestStatusFlags = DB::table('status_flags')
            ->select('id', 'name', 'flaggable_id')
            ->where('flaggable_type', 'App\Models\Inflows\Invoice')
            ->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected', 'Tax certificate on-hand'])
            ->whereIn('id', function ($query) {
                $query->select(DB::raw('MAX(id)'))
                    ->from('status_flags as sf')
                    ->whereColumn('sf.flaggable_id', 'status_flags.flaggable_id')
                    ->where('sf.flaggable_type', 'App\Models\Inflows\Invoice')
                    ->groupBy('sf.flaggable_id');
            });
        /** @var \Illuminate\Database\Eloquent\Collection|\App\Models\Inflows\Invoice['gross_amount'] $invoiceData */
        $invoiceData = Invoice::organizationWide()
            ->joinSub($latestStatusFlags, 'latestStatusFlags', function ($join) {
                $join->on('invoices.id', '=', 'latestStatusFlags.flaggable_id');
            })
            ->select(
                DB::raw('COUNT(*) as invoiceCount'),
                DB::raw('SUM(total) as gross_amount'),
                DB::raw('SUM(ptd) as paid_amount'),
                DB::raw('SUM(CASE WHEN latestStatusFlags.name = "Tax certificate on-hand" THEN invoices.ewt ELSE 0 END) as ewt_amount'),
                DB::raw('SUM(CASE WHEN due_date >= ? THEN total - ptd ELSE 0 END) as current'),
                DB::raw('SUM(CASE WHEN due_date <= ? AND due_date >= ? THEN total - ptd ELSE 0 END) as less_thirty'),
                DB::raw('SUM(CASE WHEN due_date < ? AND due_date >= ? THEN total - ptd ELSE 0 END) as thirty_sixty'),
                DB::raw('SUM(CASE WHEN due_date < ? AND due_date >= ? THEN total - ptd ELSE 0 END) as sixty_ninety'),
                DB::raw('SUM(CASE WHEN due_date < ? THEN total - ptd ELSE 0 END) as more_ninety'),
                DB::raw('SUM(CASE WHEN due_date >= ? AND latestStatusFlags.name = "Tax certificate on-hand" THEN ewt ELSE 0 END) as ewt_current'),
                DB::raw('SUM(CASE WHEN due_date <= ? AND due_date >= ? AND latestStatusFlags.name = "Tax certificate on-hand" THEN ewt ELSE 0 END) as ewt_less_thirty'),
                DB::raw('SUM(CASE WHEN due_date < ? AND due_date >= ? AND latestStatusFlags.name = "Tax certificate on-hand" THEN ewt ELSE 0 END) as ewt_thirty_sixty'),
                DB::raw('SUM(CASE WHEN due_date < ? AND due_date >= ? AND latestStatusFlags.name = "Tax certificate on-hand" THEN ewt ELSE 0 END) as ewt_sixty_ninety'),
                DB::raw('SUM(CASE WHEN due_date < ? AND latestStatusFlags.name = "Tax certificate on-hand" THEN ewt ELSE 0 END) as ewt_more_ninety')
            )
            ->setBindings([
                $today,
                $oneDayAgo, $thirtyDaysAgo,
                $thirtyDaysAgo, $sixtyDaysAgo,
                $sixtyDaysAgo, $ninetyDaysAgo,
                $ninetyDaysAgo,
                $today,
                $oneDayAgo, $thirtyDaysAgo,
                $thirtyDaysAgo, $sixtyDaysAgo,
                $sixtyDaysAgo, $ninetyDaysAgo,
                $ninetyDaysAgo,
            ], 'select')
            ->first();

        $unpaid_amount = $invoiceData->gross_amount - $invoiceData->paid_amount - $invoiceData->ewt_amount;
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;

        return view('widgets.home_invoice_insights', [
            'config' => $this->config,
            'invoiceCount' => $invoiceData->invoiceCount,
            'grossAmount' => $invoiceData->gross_amount,
            'paidAmount' => $invoiceData->paid_amount,
            'unpaidAmount' => $unpaid_amount,
            'current' => $invoiceData->current - $invoiceData->ewt_current,
            'less_thirty' => $invoiceData->less_thirty - $invoiceData->ewt_less_thirty,
            'thirty_sixty' => $invoiceData->thirty_sixty - $invoiceData->ewt_thirty_sixty,
            'sixty_ninety' => $invoiceData->sixty_ninety - $invoiceData->ewt_sixty_ninety,
            'more_ninety' => $invoiceData->more_ninety- $invoiceData->ewt_more_ninety,
        ]);
    }
}
