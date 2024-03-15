<?php

namespace App\Widgets;

use App\Models\Inflows\Invoice;
use Arrilot\Widgets\AbstractWidget;
use Carbon\Carbon;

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
        $today = date('Y-m-d');
        $invoices = Invoice::organizationWide()
            ->sortable()
            ->orderBy('due_date')
            ->get();
        $invoiceCount = $invoices->count();
        $gross_amount = $invoices->sum('total');
        $paid_amount = $invoices->sum('ptd');
        $unpaid_amount = $gross_amount - $paid_amount;

        $invoices = Invoice::organizationWide()
            ->sortable()
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->orderBy('due_date')
            ->get();

        $reportDate = Carbon::parse($today);
        $oneDayAgo = $reportDate->copy()->subDays(1);
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $invoices
            ->where('due_date', '>=', $reportDate->copy()->toDateString())
            ->map(function ($item) {
                return $item->total - $item->ptd;
            })
            ->sum();
        $less_thirty = $invoices
            ->where('due_date', '<=', $oneDayAgo->toDateString())
            ->where('due_date', '>=', $thirtyDaysAgo->toDateString())
            ->map(function ($item) {
                return $item->total - $item->ptd;
            })
            ->sum();
        $thirty_sixty = $invoices
            ->where('due_date', '<', $thirtyDaysAgo->toDateString())
            ->where('due_date', '>=', $sixtyDaysAgo->toDateString())
            ->map(function ($item) {
                return $item->total - $item->ptd;
            })
            ->sum();
        $sixty_ninety = $invoices
            ->where('due_date', '<', $sixtyDaysAgo->toDateString())
            ->where('due_date', '>=', $ninetyDaysAgo->toDateString())
            ->map(function ($item) {
                return $item->total - $item->ptd;
            })
            ->sum();
        $more_ninety = $invoices
            ->where('due_date', '<', $ninetyDaysAgo->toDateString())
            ->map(function ($item) {
                return $item->total - $item->ptd;
            })
            ->sum();
        $unpaid_amount = $unpaid_amount > 0 ? max($unpaid_amount, 1) : 0;

        return view('widgets.home_invoice_insights', [
            'config' => $this->config,
            'invoiceCount' => $invoiceCount,
            'grossAmount' => $gross_amount,
            'paidAmount' => $paid_amount,
            'unpaidAmount' => $unpaid_amount,
            'current' => $current,
            'less_thirty' => $less_thirty,
            'thirty_sixty' => $thirty_sixty,
            'sixty_ninety' => $sixty_ninety,
            'more_ninety' => $more_ninety,
        ]);
    }
}
