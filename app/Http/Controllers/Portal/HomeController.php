<?php

namespace App\Http\Controllers\Portal;

use App\Models\Activity;
use App\Http\Controllers\Controller;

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
