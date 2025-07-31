<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    
    public function index(Request $request)
    {
        // $this->authorize('view roles');

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organizations Management'],
        ];

        $search = $request->get('search', '');
        $organizations = Organization::search($search)
            ->with('users')
            ->whereHas('platforms', function($query){
                $query->where('alias', 'maxima');
            })
            ->paginate(12);


        return view(
            'core.organizations.index',
            compact(
                'breadcrumbs',
                'search',
                'organizations',
            )
        );
    }


    public function show($cipher)
    {
        // $this->authorize('view roles');

        $organization = Organization::where('id', decrypt($cipher))->firstOrFail();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => route('core.organizations.index'), 'name' => 'Organizations Management'],
            ['name' => "$organization->name Profile"]
        ];

        return view('core.organizations.show', compact(
            'breadcrumbs',
            'organization',
        ));
    }
}
