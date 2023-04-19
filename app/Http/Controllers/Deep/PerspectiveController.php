<?php

namespace App\Http\Controllers\Deep;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\PerspectiveStoreRequest;
use App\Models\Category;
use App\Models\Module;
use App\Models\Perspective;
use Illuminate\Http\Request;
use Str;

class PerspectiveController extends Controller
{
    public function index(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Settings'],
            ['name' => 'DIP List'],
        ];

        $perspectives = Perspective::with('categories')->get();

        return view('deep.perspectives.index', compact('perspectives', 'org', 'breadcrumbs'));
    }

    public function create()
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Settings'],
            ['name' => 'DIP List'],
            ['name' => 'Create DIP Template'],
        ];

        $inflows = Module::whereType('inflows')->get();
        $outflows = Module::whereType('outflows')->get();
        $others = Module::whereNull('type')->get();
        // $categories = Category::all();


        return view('deep.perspectives.create', 
        compact('inflows', 'outflows', 'others',
        'org', 'breadcrumbs'));
    }

    public function store(PerspectiveStoreRequest $request)
    {
        $this->authorize('create', Perspective::class);

        $categories = explode(',', $request->categories);
        
        $modules = explode(',', $request->modules);
        $perspective = new Perspective();
        $perspective->name = $request->name;
        $perspective->description = $request->description;
        $perspective->save();
        
        $perspective->attachCategories($categories);
        $perspective->modules()->attach($modules);

        return redirect()
            ->route('deep.settings.perspectives.index')
            ->withSuccess('DIP Template added successfully!');
    }
}
