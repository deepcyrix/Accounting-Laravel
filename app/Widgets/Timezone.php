<?php

namespace App\Widgets;

use App\Models\Timezone as Time;
use Arrilot\Widgets\AbstractWidget;

class Timezone extends AbstractWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    /**
     * The number of seconds before each reload.
     *
     * @var int|float
     */
    public $reloadTimeout = 30;

    public function placeholder()
    {
        $loader = '<div class="card-body d-flex text-center justify-content-center align-items-center" style="height: 300px">
                    <div class="text-primary my-auto">
                        <div class="spinner-grow" id="loader" role="status">
                        </div>
                        <div class="sr-only">Loading...</div>
                    </div>
                    </div>';

        return $loader;
    }

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $timezones = Time::all();

        return view('widgets.timezone', [
            'config' => $this->config,
            'timezones' => $timezones,
        ]);
    }
}
