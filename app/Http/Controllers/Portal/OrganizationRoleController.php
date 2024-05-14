<?php

namespace App\Http\Controllers\Portal;

use App\Models\Module;
use App\Models\Role;
use App\Models\Verb;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizationRoleController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $roles = Role::withCount('users')
            ->activeOrganizationWide()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.organization.roles.table', compact('roles'));
        }

        return view('portal.organization.roles.index', compact(
            'breadcrumbs',
            'organization',
            'modules',
            'roles',
        ));
    }

    public function create(Request $request)
    {
        $organization = auser()->organization;
        $this->authorize('view', $organization);

        $modules = getDocModules();
        $safePermissions = getSafePermissions();

        return view('portal.organizations.roles.create',
            compact('modules', 'safePermissions'));
    }
}
