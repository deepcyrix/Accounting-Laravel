<?php

namespace App\Livewire\Reports\SalesSummaryReport;

use App\Models\Reports\CustomReport;
use Livewire\Component;

class CustomReportList extends Component
{
    public function render()
    {
        $custom_reports = CustomReport::organizationWide()
            ->where('slug', 'sales-summary')
            ->orderBy('created_at')
            ->get();

        return view('livewire.reports.sales-summary-report.custom-report-list', [
            'custom_reports' => $custom_reports,
        ]);
    }
}
