<?php

namespace App\Widgets;

use App\Models\User;
use Arrilot\Widgets\AbstractWidget;

class UserStatuses extends AbstractWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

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

    public $reloadTimeout = 30;

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $clientend = User::where('type', '=', 'clientend')
                        ->orderBy('last_seen', 'DESC')
                        ->get();
        $deepend = User::where('type', '=', 'deepend')
                        ->orderBy('last_seen', 'DESC')
                        ->get();

        return view('widgets.user_statuses', [
            'config' => $this->config,
            'clientend' => $clientend,
            'deepend' => $deepend,
        ]);
    }
}
