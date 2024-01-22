<?php

namespace App\Http\Controllers\Deep;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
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
            ->orderBy('mediable_type')
            ->orderBy('mediable_id')
            ->orderBy('type')
            ->latest()
            ->paginate(25)
            ->withQueryString();
        $groupedMediaFiles = $mediaFiles->groupBy('mediable_type');

        if ($request->ajax()) {
            return view('deep.media-files.table', compact('mediaFiles', 'groupedMediaFiles'));
        }

        return view('deep.media-files.index', compact('breadcrumbs', 'mediaFiles', 'groupedMediaFiles', 'search'));
    }
}
