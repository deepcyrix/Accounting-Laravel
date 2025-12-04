<?php

namespace App\Livewire\Reports\ScenarioAnalysisReport;

use App\Helpers\CollectionHelper;
use App\Models\Core\Category;
use App\Models\Reports\ScenarioReport;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class OtherInflowTab extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $scenario_id;
    public $date;
    public $period;

    public array $openPeriods = [];
    public $categories;

    public $pdfView;

    public function mount($scenario_id, $date, $period, $categories = [], $pdfView = false)
    {
        $this->scenario_id = $scenario_id;
        $this->date = $date;
        $this->period = $period;
        $this->categories = $categories;
        $this->pdfView = $pdfView;
    }

    public function toggleCollapse($periodId)
    {
        $this->openPeriods[$periodId] = !($this->openPeriods[$periodId] ?? false);
    }
    public function render()
    {
        $date = $this->date;
        $period = strtolower($this->period);
        $titleRange = getTitleRangeRolling($date, $period);
        $rangeFromNow = $titleRange['rangeFromNow'];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $scenario = ScenarioReport::with([
                'inflowPeriods' => function ($query) use($rangeFromNow, $allCategoryIds) {
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where(function ($query) use ($rangeFromNow) {
                        $query->where('start_date', '<=', end($rangeFromNow));
                    });
                    $query->whereHas('otherInflows', function($query) use($allCategoryIds) {
                        $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                            $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                                $q->whereIn('categories.id', $allCategoryIds);
                            });
                        });
                    });
                },
                'inflowPeriods.otherInflows' => function ($query) use ($rangeFromNow, $allCategoryIds){
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where('expected_date', '<=', end($rangeFromNow));
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                },
                'inflows' => function ($query) use ($rangeFromNow, $allCategoryIds){
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    });
                    $query->where('expected_date', '<=', end($rangeFromNow));
                    $query->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                        $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                            $q->whereIn('categories.id', $allCategoryIds);
                        });
                    });
                },
            ])
            ->withSum(['inflowPeriods as total_period_amount' => function ($query) use($rangeFromNow){
                $query->where(function ($query) use ($rangeFromNow) {
                    $query->where('start_date', '<=', end($rangeFromNow));
                });
            }], 'other_inflow_periods.grand_total')
            ->find($this->scenario_id);
        $periods = $scenario
            ->inflowPeriods;
        
        $includedInflows = $scenario
            ->inflows
            ->filter(fn ($inflow) => $inflow->pivot->included);

        $excludedInflows = $scenario
            ->inflows
            ->filter(fn ($inflow) => $inflow->pivot->included == false);

        $grand_total = $includedInflows->sum('total_expected_amt') + $excludedInflows->sum('total_expected_amt');

        if ($this->pdfView == false) {
            $paginatedInflowPeriods = CollectionHelper::paginate($periods, 25);
        }
        else {
            $paginatedInflowPeriods = $periods;
        }

        return view(
            'livewire.reports.scenario-analysis-report.other-inflow-tab',
            [
                'scenario' => $scenario,
                'periods' => $paginatedInflowPeriods,
                'frequency' => $this->period,
                'includedInflows' => $includedInflows,
                'excludedInflows' => $excludedInflows,
                'grand_total' => $grand_total
            ]
        );
    }

    public function toggleInflow($inflowPeriodId, $value)
    {
        $scenario = ScenarioReport::with(['inflowPeriods.otherInflows'])->find($this->scenario_id);

        $scenario->inflowPeriods()->updateExistingPivot($inflowPeriodId, [
            'included' => $value === true || $value === 'true',
        ]);

        $period = $scenario->inflowPeriods->firstWhere('id', $inflowPeriodId);

        foreach ($period->otherInflows as $inflow) {
            $scenario->inflows()->updateExistingPivot($inflow->id, [
                'included' => $value === true || $value === 'true',
            ]);
        }
        $this->dispatch('render-summary');
    }
}
