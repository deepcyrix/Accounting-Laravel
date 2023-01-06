<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        // dd(auser()->organizations);
        return view('portal.home');
    }
}
