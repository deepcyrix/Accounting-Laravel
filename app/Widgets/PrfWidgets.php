<?php

namespace App\Widgets;

use App\Models\Outflows\PaymentRequest;
use Arrilot\Widgets\AbstractWidget;

class PrfWidgets extends AbstractWidget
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
        //

        return view('widgets.prf_widgets', [
            'config' => $this->config,
        ]);
    }
}
