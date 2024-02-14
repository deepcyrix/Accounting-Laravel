<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Platform;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Feedback'],
        ];

        $platform = Platform::whereAlias(config('app.platform_alias'))->first();

        $feedbacks = Feedback::with(['user', 'organization'])
            ->where('platform_id', $platform->id)
            ->search(request('search'))
            ->paginate();

        return view('core.feedbacks.index', compact('breadcrumbs', 'feedbacks'));
    }
}
