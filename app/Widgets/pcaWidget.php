<?php

namespace App\Widgets;

use App\Models\Outflows\ProjectCashAdvance;
use Arrilot\Widgets\AbstractWidget;

class pcaWidget extends AbstractWidget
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
        $uploadedx = ProjectCashAdvance::whereNotNull('attachment')->count();
        $liquidated = ProjectCashAdvance::whereStatus('liquidated')->count();
        $approved = ProjectCashAdvance::whereStatus('approved')->count();

        return view('widgets.pca_widget', [
            'config' => $this->config,
            'total' => $total,
            'drafts' => $drafts,
            'submitted' => $submitted,
            'uploaded' => $uploaded + $uploadedx,
            'liquidated' => $liquidated,
            'approved' => $approved,
        ]);
    }
}
