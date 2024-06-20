<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ArtisanController extends Controller
{
    public function index()
    {
        $commands = $this->getFilteredArtisanCommands();

        return view('system.artisans', compact('commands'));
    }

    public function execute(Request $request)
    {
        $request->validate([
            'command' => 'required|string',
            'parameter' => 'nullable|string',
        ]);

        $command = $request->input('command');
        $parameter = $request->input('parameter');

        $parameters = [];
        if ($parameter !== null) {
            $parameters['parameter'] = $parameter;
        }

        Artisan::call($command, $parameters);
        $output = Artisan::output();

        return $output;
    }

    protected function getArtisanCommands()
    {
        $artisan = app('Illuminate\Contracts\Console\Kernel');
        $commands = $artisan->all();

        $commandNames = array_keys($commands);

        return $commandNames;
    }

    protected function getFilteredArtisanCommands()
    {
        $artisan = app('Illuminate\Contracts\Console\Kernel');
        $commands = $artisan->all();

        $excludedCommands = [
            'serve', 'list', 'test',
            'help', 'completion',
            '_complete', 'db',
            'migrate', 'migrate:install', 'migrate:refresh', 'migrate:reset',
            'migrate:rollback', 'migrate:status',
        ];

        $filteredCommands = array_filter($commands, function ($command, $name) use ($excludedCommands) {
            return ! in_array($name, $excludedCommands);
        }, ARRAY_FILTER_USE_BOTH);

        $commandNames = array_keys($filteredCommands);

        return $commandNames;
    }
}
