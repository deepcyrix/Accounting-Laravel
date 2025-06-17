<?php

namespace App\Livewire\Reports\ScenarioAnalysisReport;

use App\Models\Reports\ScenarioReport;
use Livewire\Component;

class ScenarioList extends Component
{
    public function render()
    {
        $scenarios = ScenarioReport::organizationWide()
            ->get();

        return view('livewire.reports.scenario-analysis-report.scenario-list', [
            'scenarios' => $scenarios
        ]);
    }
}
