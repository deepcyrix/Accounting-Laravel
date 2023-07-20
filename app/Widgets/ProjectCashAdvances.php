<?php

namespace App\Widgets;

use App\Models\Outflows\ProjectCashAdvance;
use Arrilot\Widgets\AbstractWidget;

class ProjectCashAdvances extends AbstractWidget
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
        $total = ProjectCashAdvance::count();
        $drafts = ProjectCashAdvance::whereStatus('draft')->count();
        $submitted = ProjectCashAdvance::whereStatus('submitted')->count();
        $uploaded = ProjectCashAdvance::whereStatus('uploaded')->count();
        // $uploadedx = ProjectCashAdvance::attachments()->whereType('ff')->count();
        $liquidated = ProjectCashAdvance::whereStatus('liquidated')->count();
        $approved = ProjectCashAdvance::whereStatus('approved')->count();

        $uploadedx = ProjectCashAdvance::with('attachments')->get()
            ->loadMorphCount('mediable', [
                ProjectCashAdvance::class => ['project_cash_advances'],
            ])->count();

        return view('widgets.project_cash_advances', [
            'config' => $this->config,
            'total' => $total,
            'drafts' => $drafts,
            'submitted' => $submitted,
            'uploaded' => intval($uploaded) + intval($uploadedx),
            'liquidated' => $liquidated,
            'approved' => $approved,
        ]);
    }
}
