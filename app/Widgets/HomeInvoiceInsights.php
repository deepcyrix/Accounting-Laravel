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
        $thirtyDaysAgo = $reportDate->copy()->subDays(30);
        $sixtyDaysAgo = $reportDate->copy()->subDays(60);
        $ninetyDaysAgo = $reportDate->copy()->subDays(90);

        $current = $invoices
            ->where('due_date', '>=', $today)
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->sum('total');
        $less_thirty = $invoices
            ->where('due_date', '<', $thirtyDaysAgo)
            ->where('due_date', '>=', $today)
            ->sum('total');
        $thirty_sixty = $invoices
            ->where('due_date', '<', $thirtyDaysAgo)
            ->where('due_date', '>=', $sixtyDaysAgo)
            ->sum('total');
        $sixty_ninety = $invoices
            ->where('due_date', '<', $sixtyDaysAgo)
            ->where('due_date', '>=', $ninetyDaysAgo)
            ->sum('total');
        $more_ninety = $invoices->where('due_date', '<', $ninetyDaysAgo)->sum('total');

        if($unpaid_amount < 1) {
            $unpaid_amount = 1;
        }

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
