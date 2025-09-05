<?php

namespace App\Livewire\Reports\CashflowSummaryReport;

use App\Models\Reports\CustomReport;
use Livewire\Component;

class CustomReportList extends Component
{
    public function render()
    {
        $custom_reports = CustomReport::organizationWide()
            ->where('slug', 'cashflow-summary')
            ->orderBy('created_at')
            ->get();

        return view('livewire.reports.cashflow-summary-report.custom-report-list', [
            'custom_reports' => $custom_reports
        ]);
    }
}
