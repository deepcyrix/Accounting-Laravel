<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Activity;

class HomeController extends Controller
{
    public function index()
    {
        $activities = Activity::query()
            ->organizationWide()
            ->get();

        // dd($activities);
        return view('portal.home');
    }
}
