<?php

namespace App\Widgets;

use Arrilot\Widgets\AbstractWidget;
use Illuminate\Support\Facades\DB;

class InputTaxSummaryWidget extends AbstractWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    /**
     * Execute the widget.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function run()
    {
        $totals = DB::table('payment_request_items')
            ->join('payment_breakdowns', 'payment_request_items.payment_request_id', '=', 'payment_breakdowns.payment_request_id')
            ->select(
                DB::raw('SUM(CASE WHEN payment_request_items.input_tax_type = "cgne" THEN payment_request_items.input_tax ELSE 0 END) AS cgne_total'),
                DB::raw('SUM(CASE WHEN payment_request_items.input_tax_type = "cge" THEN payment_request_items.input_tax ELSE 0 END) AS cge_total'),
                DB::raw('SUM(CASE WHEN payment_request_items.input_tax_type = "dpg" THEN payment_request_items.input_tax ELSE 0 END) AS dpg_total'),
                DB::raw('SUM(CASE WHEN payment_request_items.input_tax_type = "ig" THEN payment_request_items.input_tax ELSE 0 END) AS ig_total'),
                DB::raw('SUM(CASE WHEN payment_request_items.input_tax_type = "dps" THEN payment_request_items.input_tax ELSE 0 END) AS dps_total'),
                DB::raw('SUM(CASE WHEN payment_request_items.input_tax_type = "srn" THEN payment_request_items.input_tax ELSE 0 END) AS srn_total'),
                DB::raw('SUM(CASE WHEN payment_request_items.input_tax_type = "oth" THEN payment_request_items.input_tax ELSE 0 END) AS oth_total')
            )
            ->where('payment_request_items.organization_id', auser()->active_organization_id)
            ->first();

        return view('widgets.input_tax_summary', [
            'config' => $this->config,
            'totals' => $totals,
        ]);
    }
}

