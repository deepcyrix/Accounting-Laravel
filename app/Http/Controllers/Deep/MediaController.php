<?php

namespace App\Http\Controllers\Deep;

use App\Models\MediaFile;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Media Files'],
        ];

        $search = $request->get('search', '');
        $mediaFiles = MediaFile::search($search)
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('deep.media-files.index', compact('breadcrumbs', 'mediaFiles', 'search'));
    }
}
