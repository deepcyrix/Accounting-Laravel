<?php

namespace App\Livewire\Reports\ExpenseSummary;

use App\Models\Reports\CustomReport;
use Livewire\Component;

class CustomReportList extends Component
{
    public function render()
    {
        $custom_reports = CustomReport::organizationWide()
            ->where('slug', 'expense-summary')
            ->orderBy('created_at')
            ->get();

        return view('livewire.reports.expense-summary.custom-report-list', [
            'custom_reports' => $custom_reports
        ]);
    }
}
