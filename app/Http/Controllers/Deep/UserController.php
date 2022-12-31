<?php

namespace App\Http\Controllers\Deep;

use App\Models\Organization;
use App\Models\Platform;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterUserRequest;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Jobs\SendRecoveryEmail;
use App\Models\User;
use Illuminate\Http\Request;
use PDF;
use App\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', User::class);

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Users'],
        ];

        $search = $request->get('search', '');
        $organizations = Organization::all();
        $platforms = Platform::all();
        $roles = Role::all();
        $users = User::search($search)
            ->with('roles')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.users.table', compact('users'));
        }

        return view('deep.users.index', compact('breadcrumbs', 'users', 'roles', 'platforms', 'organizations', 'search'));
    }

    public function store(UsersStoreRequest $request)
    {
        $this->authorize('create', User::class);

        $user = new Organization();
        $user->name = $request->name;
        $user->type = $request->type;
        $user->status = $request->status;

        $uuid = Str::uuid();
        $user->uuid = $uuid;
        if(request()->hasFile('logo')) {
            $file = request()->file('logo');
            $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            request()->logo->storeAs('logos', $path);
            $user->logo = $path;
        }
        $user->save();

        foreach($request->platforms as $platform){
            $user->platforms()->attach([$platform]);
        }
        return redirect()
            ->route('deep.organizations.index')
            ->withSuccess('Organization added successfully!');
    }

    public function edit($id)
    {
        $user = User::find($id);
        return response()->json($user);
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        User::whereIn('id', $bulkids)->delete();
        return redirect()->route('deep.users.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
