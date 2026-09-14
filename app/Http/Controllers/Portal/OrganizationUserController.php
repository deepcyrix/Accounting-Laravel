<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\InvitationProcessRequest;
use App\Jobs\SendAddUserJob;
use App\Jobs\SendInvitationEmail;
use App\Models\Activity;
use App\Models\Invitation;
use App\Models\Module;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Models\Verb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use stdClass;

class OrganizationUserController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $modules = Module::all();
        $verbs = Verb::all();

        $userIds = $organization->users->pluck('id');
        $search = $request->get('search', '');
        $users = User::whereIn('id', $userIds)
            ->where('type', '!=', 'backoffice')
            ->sortable()
            ->search($search)
            ->orderBy('last_seen', 'desc')
            ->paginate(50);

        $availableUsers = User::whereNotIn('id', $userIds)
            ->where('type', '!=', 'deepend')
            ->where('type', '!=', 'backoffice')
            ->inRandomOrder()
            ->get();

        setPermissionsTeamId($organization->id);
        $roles = Role::where('active_organization_id', $organization->id)->get();
        if ($request->ajax()) {
            return view('portal.organization.users.table', compact('users','organization'));
        }

        $activities = Activity::organizationWide()
            ->where('subject_type', User::class)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('portal.organization.users.index',
        compact(
            'breadcrumbs',
            'organization',
            'users',
            'search',
            'roles',
            'modules',
            'verbs',
            'availableUsers',
            'activities'
        ));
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

        // dispatch(new SendInvitationEmail($details->email, $details));
        SendInvitationEmail::dispatch($details->email, $details)
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_emails');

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
            'email' => 'required|email|max:255|unique:mysql2.users,email,'.$user->id,
            'roles' => 'required|array|min:1',
            'bio' => 'nullable|string',
            'phone' => 'nullable|max:255|string|unique:mysql2.users,phone,'.$user->id,
        ]);
        //For Activity Log
        $original = $user->getOriginal();
        $originalRoles = $user->roles->pluck('name')->toArray();

        if ($user->email != $request->email) {
            $user->email_verified_at = null;
            $user->save();
        }
        $user->update($validated);
        $exrole = $user->getRoleNames();
        if ($exrole == $request->roles) {
        } else {
            $user->roles()->detach();
            $roles = Role::findMany($request->roles);
            $user->syncRoles($roles);
        }
        $user->updateColumns($original, auser()->organization->id, $originalRoles);

        session()->flash('success', 'Selected user has been updated!');

        return redirect()->route('portal.organization.users');
    }

    public function activate($id)
    {
        $user = User::find($id);
        $this->authorize('update', $user);
        if (! $user->is_active) {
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
        $user->deactivateLog(auser()->organization->id);
        session()->flash('success', 'User has been updated!');

        return redirect()->route('portal.organization.users');
    }

    public function removeOrganization($user_id, $organization_id)
    {
        $user = User::find($user_id);
        $this->authorize('update', $user);
        if ($user->is_active) {
            $user->organizations()->detach($organization_id);
        }
        $user->save();
        $user->removeLog(auser()->organization->id);
        session()->flash('success', 'User has been remove to the Organization!');

        return redirect()->route('portal.organization.users');
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'user_email' => [
                'required',
                'exists:mysql2.users,email',
            ],
            'roles' => 'required|array|min:1',
        ], [
            'user_email.required' => 'Email of the user is required.',
            'user_email.exists' => 'User does not exists.',
            'roles.required' => 'At least one role must be selected.',
            'roles.array' => 'Roles should be an array.',
            'roles.min' => 'At least one role must be provided.',
        ]);
        $this->authorize('create', User::class);
        $user = User::with('organizations')->where('email', $request->user_email)->firstOrFail();
        $organization = auser()->organization;
        if ($user->organizations->contains('id', $organization->id)) {
            session()->flash('info', 'User is already a member of this organization.');

            return redirect()->route('portal.organization.users');
        }

        $roles = collect([]);
        foreach ($request->roles as $role) {
            $find = Role::select('id', 'name', 'active_organization_id')->findOrFail($role);
            $roles->push($find);
        }

        $user->organizations()->attach($organization->id);
        $user->save();
        foreach ($roles as $roleName) {
            $role = \App\Models\Role::where('name', $roleName->name)
                ->whereActiveOrganizationId($organization->id)
                ->firstOrFail();
            if ($role) {
                $user->assignRole($role);
            }
        }
        $object = new stdClass();
        $object->user = $user;
        $object->organization = $organization;

        SendAddUserJob::dispatch($user->email, $object, $roles)
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_emails');

        session()->flash('success', 'User has been added to the organization!');

        return redirect()->route('portal.organization.users');
    }

    public function accept(Request $request, $organization, $roles, $details)
    {
        if (! Auth::check()) {
            abort(404);
        }

        $org = Organization::where('code', decrypt($organization))->first();
        $user = auser();
        $invitation = Invitation::where('token', $details)->first();

        if (! $invitation) {
            abort(404);
        }

        //Validation if the user is already part of the organization
        if ($user->organizations->contains('id', $org->id)) {
            session()->flash('info', 'You are already a member of this organization.');

            return redirect()->route('portal.home');
        }
        //Validation the right auth user accepted the invite
        if ($user->email != $invitation->email) {
            session()->flash('warning', 'You do not have permission to accept this invitation.');

            return redirect()->route('portal.home');
        }
        $user->organizations()->attach($org->id);
        $user->active_organization_id = $org->id;
        $user->save();
        setPermissionsTeamId($user->active_organization_id);
        $roles = decrypt($roles);
        foreach ($roles as $roleName) {
            $role = \App\Models\Role::where('name', $roleName->name)->whereActiveOrganizationId($org->id)->first();
            if ($role) {
                $user->assignRole($role);
            }
        }
        $invitation->delete();
        session()->flash('success', 'Successfully accepted the invitation!');

        return redirect()->route('portal.home');
    }

    public function sendReset(Request $request, $id)
    {
        $user = User::findOrFail($id);
        if ($user) {
            $status = Password::sendResetLink(['email' => $user->email]);

            if ($status === Password::RESET_LINK_SENT) {
                session()->flash('success', 'Reset password has been sent!');
                return redirect()->route('portal.organization.users');
            } else {
                return redirect()->route('portal.organization.users');
            }
        }
    }
}
