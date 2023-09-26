<?php

namespace App\Widgets;

use App\Models\Inflows\Invoice;
use Arrilot\Widgets\AbstractWidget;
use Carbon\Carbon;

class DetailedAging extends AbstractWidget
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
        $invoice = Invoice::organizationWide()
            ->where('due_date', '<=', Carbon::now())
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->get();
        $gross_amount = $invoice->sum('total');
        $unpaid_amoount = $invoice->sum('total') - $invoice->sum('ptd');
        $less_thirty = $invoice->where('due_date', '>=', Carbon::now()->subDays(30))->sum('total');
        $thirty_sixty = $invoice
            ->where('due_date', '<', Carbon::now()->subDays(30))
            ->where('due_date', '>=', Carbon::now()->subDays(60))
            ->sum('total');
        $sixty_ninety = $invoice
            ->where('due_date', '<', Carbon::now()->subDays(60))
            ->where('due_date', '>=', Carbon::now()->subDays(90))
            ->sum('total');
        $more_ninety = $invoice->where('due_date', '<', Carbon::now()->subDays(90))->sum('total');

        return view('widgets.detailed_aging', [
            'config' => $this->config,
            'gross_amount' => $gross_amount,
            'unpaid_amoount' => $unpaid_amoount,
            'less_thirty' => $less_thirty,
            'thirty_sixty' => $thirty_sixty,
            'sixty_ninety' => $sixty_ninety,
            'more_ninety' => $more_ninety,
        ]);
    }
}
