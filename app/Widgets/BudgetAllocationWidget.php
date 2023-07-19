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
        $drafts = BudgetAllocation::whereStatus('draft')->count();
        $submitted = BudgetAllocation::whereStatus('submitted')->count();
        $uploaded = BudgetAllocation::whereStatus('uploaded')->count();
        $requested = BudgetAllocation::whereStatus('requested')->count();
        $closed = BudgetAllocation::whereStatus('closed')->count();

        $uploadedx = BudgetAllocation::with('attachments')->get()
            ->loadMorphCount('mediable', [
                BudgetAllocation::class => ['budget_allocations'],
            ])->count();

        return view('widgets.budget-allocations', [
            'config' => $this->config,
            'total' => $total,
            'drafts' => $drafts,
            'submitted' => $submitted,
            'uploaded' => intval($uploaded) + intval($uploadedx),
            'requested' => $requested,
            'closed' => $closed,
        ]);
    }
}
