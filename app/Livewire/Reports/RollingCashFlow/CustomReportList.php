<?php

namespace App\Livewire\Reports\RollingCashFlow;

use App\Models\Reports\CustomReport;
use Livewire\Component;

class CustomReportList extends Component
{
    public function render()
    {
        $custom_reports = CustomReport::organizationWide()
            ->where('slug', 'rolling-cashflow-forecast')
            ->orderBy('created_at')
            ->get();

        return view('livewire.reports.rolling-cash-flow.custom-report-list', [
            'custom_reports' => $custom_reports
        ]);
    }
}
