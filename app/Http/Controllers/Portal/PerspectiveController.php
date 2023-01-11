<?php

namespace App\Http\Controllers\Portal;

use App\Http\Requests\PerspectiveStoreRequest;
use App\Http\Requests\PerspectiveUpdateRequest;
use App\Models\Perspective;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PerspectiveController extends Controller
{
   public function dip_index()
    {
        $client = auser()->client;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Settings'],
            ['name' => 'DIP List']
        ];

        return view('portal.settings.dip.index', compact('client', 'breadcrumbs'));
    }

    public function dip_create()
    {
        $client = auser()->client;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Settings'],
            ['name' => 'DIP'],
            ['name' => 'New']
        ];

        return view('portal.settings.dip.create', compact('client', 'breadcrumbs'));
    }

    public function dip_edit()
    {
        $client = auser()->client;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Settings'],
            ['name' => 'DIP'],
            ['name' => 'edit']
        ];

        return view('portal.settings.dip.edit', compact('client', 'breadcrumbs'));
    }
}
