<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ArtisanController extends Controller
{
    public function index()
    {
        // Get all available Artisan commands
        $commands = $this->getArtisanCommands();

        // Return view with form to input command
        return view('artisan.index', compact('commands'));
    }

    public function execute(Request $request)
    {
        // Validate the request
        $request->validate([
            'command' => 'required|string',
        ]);

        // Execute the Artisan command
        $output = Artisan::call($request->input('command'));

        // Get the output of the command
        $output = Artisan::output();

        // Get all available Artisan commands
        $commands = $this->getArtisanCommands();

        // Return response with output
        return view('artisan.index', compact('output', 'commands'));
    }

    protected function getArtisanCommands()
    {
        // Get all available Artisan commands
        $artisan = app('Illuminate\Contracts\Console\Kernel');
        $commands = $artisan->all();

        // Extract the command names
        $commandNames = array_keys($commands);

        return $commandNames;
    }
}
