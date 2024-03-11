<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\InvitationProcessRequest;
use App\Jobs\SendAddUserJob;
use App\Jobs\SendInvitationEmail;
use App\Models\Invitation;
use App\Models\Module;
use App\Models\Role;
use App\Models\User;
use App\Models\Verb;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

        $modules = Module::all();
        $verbs = Verb::all();

        $userIds = $organization->users->pluck('id');
        $search = $request->get('search', '');
        $users = User::whereIn('id', $userIds)
            ->sortable()
            ->search($search)
            ->orderBy('last_seen', 'desc')
            ->paginate(10);

        $availableUsers = User::whereNotIn('id', $userIds)
            ->where('type','!=','deepend')
            ->inRandomOrder()
            ->get();

        setPermissionsTeamId($organization->id);
        $roles = Role::where('active_organization_id', $organization->id)->get();
        if ($request->ajax()) {
            return view('portal.organization.users.table', compact('users'));
        }

        return view('portal.organization.users.index', compact('breadcrumbs', 'organization', 'users', 'search', 'roles', 'modules', 'verbs', 'availableUsers'));
    }

    public function process(InvitationProcessRequest $request)
    {
        $organization = auser()->organization;

        do {
            $token = Str::random(16);
        } while (Invitation::where('token', $token)->first());

        $details = Invitation::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'position' => $request->bio,
            'roles' => implode(', ', $request->roles),
            'organizations' => $organization->id,
            'token' => $token,
        ]);

        dispatch(new SendInvitationEmail($details->email, $details));

        return redirect()->route('portal.organization.users')
        ->withSuccess('New user has been invited!');
    }

    public function edit($id)
    {
        $user = User::find($id);
        $roles = $user->roles()->pluck('id');

        session()->forget('current_user');
        session()->put('current_user', $user);

        return response()->json([
            'user' => $user,
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);
        $this->authorize('update', $user);

        $validated = $request->validate([
            'first_name' => 'required|string|max:40',
            'middle_name' => 'nullable|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|max:255|unique:mysql2.users,email,' . $user->id,
            'roles' => 'required|array|min:1',
            'bio' => 'nullable|string',
            'phone' => 'nullable|max:255|string|unique:mysql2.users,phone,' . $user->id,
        ]);

        if ($user->email != $request->email) {
            $user->email_verified_at = null;
            $user->save();
        }
        $user->update($validated);
        $exrole = $user->getRoleNames();
        if ($exrole == $request->roles) {
        } else {
            $user->roles()->detach();
            $user->assignRole($request->roles);
        }

        session()->flash('success', 'Selected user has been updated!');

        return redirect()->route('portal.organization.users');
    }

    public function activate($id)
    {
        $user = User::find($id);
        $this->authorize('update', $user);
        if (!$user->is_active) {
            $user->is_active = 1;
        }
        $user->save();
        session()->flash('success', 'User has been updated!');

        return redirect()->route('portal.organization.users');
    }

    public function deactivate($id)
    {
        $user = User::find($id);
        $this->authorize('update', $user);
        if ($user->is_active) {
            $user->is_active = 0;
        }
        $user->save();
        session()->flash('success', 'User has been updated!');

        return redirect()->route('portal.organization.users');
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                function ($attribute, $value, $fail){
                    $user = User::find(decrypt($value));
                    if (!$user) {
                        $fail('User not found');
                    }
                },
            ],
            'roles' => 'required|array|min:1',
        ]);        
        $this->authorize('create', User::class);
        $user = User::with('organizations')->findOrFail(decrypt($request->user_id));
        $organization = auser()->organization;
        $roles = collect([]);
        foreach($request->roles as $role){
            $find = Role::select('id','name','active_organization_id')->findOrFail($role);
            $roles->push($find);
        }

        dispatch(new SendAddUserJob($user->email, $user, $organization, $roles));

        session()->flash('success', 'User has been invited!');
        return redirect()->route('portal.organization.users');
    }

    public function accept(Request $request, $organization)
    {

    }
}
