<?php

namespace App\Widgets;

use App\Models\Outflows\BudgetAllocation;
use Arrilot\Widgets\AbstractWidget;

class BudgetAllocationWidget extends AbstractWidget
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
        $total = BudgetAllocation::count();
        $activeCount = BudgetAllocation::whereStatus('active')->count();
        $processedCount = BudgetAllocation::whereStatus('processed')->count();

        return view('widgets.budget-allocations', [
            'config' => $this->config,
            'total' => $total,
            'activeCount' => $activeCount,
            'processedCount' => $processedCount,
        ]);
    }
}
