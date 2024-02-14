<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Feedback'],
        ];

        $feedbacks = Feedback::with(['user', 'platform', 'organization'])
            ->search(request('search'))
            ->paginate();

        return view('core.feedbacks.index', compact('breadcrumbs', 'feedbacks'));
    }
}
