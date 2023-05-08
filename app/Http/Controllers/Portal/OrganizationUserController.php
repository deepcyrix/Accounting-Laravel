<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class OrganizationUserController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $users = User::organizationWide()
            ->sortable()
            ->search($search)
            ->get();

        if ($request->ajax()) {
            return view('portal.organization.users.table', compact('users'));
        }

        return view('portal.organization.users.index', compact('breadcrumbs', 'organization', 'users', 'search'));
    }
}
