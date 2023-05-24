<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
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
        $users = User::find(auser()->id)
            ->organizationWide()
            ->sortable()
            ->search($search)
            ->paginate(10);
            
        setPermissionsTeamId($organization->id);
        $roles = Role::where('active_organization_id', $organization->id)->get();
        if ($request->ajax()) {
            return view('portal.organization.users.table', compact('users'));
        }

        return view('portal.organization.users.index', compact('breadcrumbs', 'organization', 'users', 'search','roles'));
    }

    public function edit($id)
    {
        $user = User::find($id);
        $roles = $user->roles()->pluck('id');

        return response()->json([
            'user' => $user,
            'roles' => $roles,
        ]);
        //return response()->json($user);
    }
}
