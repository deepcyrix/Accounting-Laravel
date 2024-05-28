<?php

namespace App\Widgets;

use App\Models\Organization;
use Arrilot\Widgets\AbstractWidget;

class UserWidget extends AbstractWidget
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
        $total = Organization::count();
        $local = Organization::whereType('local')->count();
        $foreign = Organization::whereType('foreign')->count();
        $onboarding = Organization::whereStatus('onboarding')->count();
        $active = Organization::whereStatus('active')->count();
        $inactive = Organization::whereStatus('inactive')->count();
        $archived = Organization::whereStatus('archived')->count();

        return view('widgets.org_widget', [
            'config' => $this->config,
            'total' => $total,
            'local' => $local,
            'foreign' => $foreign,
            'onboarding' => $onboarding,
            'active' => $active,
            'inactive' => $inactive,
            'archived' => $archived,
        ]);
    }
}
