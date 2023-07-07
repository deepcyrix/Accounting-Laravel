<?php

namespace App\Http\Controllers\Deep;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserUpdateRequest;
use App\Models\Organization;
use App\Models\Platform;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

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
        if (request()->hasFile('logo')) {
            $file = request()->file('logo');
            $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            request()->logo->storeAs('logos', $path);
            $user->logo = $path;
        }
        $user->save();

        foreach ($request->platforms as $platform) {
            $user->platforms()->attach([$platform]);
        }

        return redirect()
            ->route('deep.organizations.index')
            ->withSuccess('Organization added successfully!');
    }

    public function show($id)
    {
        if (!is_numeric($id)) {
            $id = vaultout($id);
        }

        $user = User::find($id);
        $user->load(['addresses', 'organizations', 'platforms']);

        $organizations = Organization::all();
        $platforms = Platform::all();
        $roles = Role::all();

        return view('deep.users.show', compact('user', 'organizations', 'platforms', 'roles'));
    }

    public function edit($id)
    {
        $user = User::find($id);
        $roles = $user->roles()->pluck('id');
        $organizations = $user->organizations->pluck('id');

        return response()->json([
            'user' => $user,
            'roles' => $roles,
            'organizations' => $organizations,
        ]);
    }

    public function update(UserUpdateRequest $request, $id)
    {
        $user = User::find($id);
        $this->authorize('update', $user);

        if ($user->email != $request->email) {
            $user->email_verified_at = null;
            $user->save();
        }
        $user->update($request->validated());
        $exrole = $user->getRoleNames();
        if ($exrole == $request->roles) {
        } else {
            $user->roles()->detach();
            $user->assignRole($request->roles);
        }
        $user->organizations()->detach();
        $user->organizations()->attach($request->organizations);
        // dd($user);
        // dd($user->getRoleNames()->first());
        session()->flash('success', 'Selected user has been updated!');

        return redirect()->route('deep.users.index');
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

        return redirect()->route('deep.users.index');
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

        return redirect()->route('deep.users.index');
    }

    public function destroy($id)
    {
        $this->authorize('delete', User::class);

        User::find($id)->delete();

        return redirect()->route('deep.users.index')->with('success', 'Platform has been successfully deleted!');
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

    public function archives()
    {
        $users = User::onlyTrashed()->get();
        // dd($users);
        return view('core.users.archives', compact('users'));
    }

    public function restore(Request $request, $id)
    {
        // dd($id);
        $user = User::where('id', '=', $id)->restore();
        // $user->restore();
        session()->flash('success', 'User has been restored successfully!');

        return redirect()->route('core.users.archives');
    }

    public function forceDelete($id)
    {
        $user = User::where('id', '=', $id)->forceDelete();
        session()->flash('success', 'Used has been deleted successfully!');

        return redirect()->route('core.users.archives');
    }

    public function bulkDelete(Request $request)
    {
        if ($request->bulkids) {
            $bulkids = explode(',', $request->bulkids);
            User::wherein('id', $bulkids)->delete();

            session()->flash('success', 'Selected entries have been deleted!');

            return redirect()->route('core.users.index');
        } else {
            session()->flash('danger', 'No selected entries to delete.');

            return redirect()->route('core.users.index');
        }
    }

    public function batchRestore(Request $request)
    {
        if ($request->bulkids) {
            $bulkids = explode(',', $request->bulkids);
            User::wherein('id', $bulkids)->restore();

            session()->flash('success', 'Selected entries have been restored!');

            return redirect()->route('core.users.archives');
        } else {
            session()->flash('success', 'No selected entries to delete.');

            return redirect()->route('core.users.archives');
        }
        dd($request->bulkids);
    }

    public function batchForceDelete(Request $request)
    {
        if ($request->bulkids) {
            $bulkids = explode(',', $request->bulkids);
            User::wherein('id', $bulkids)->forceDelete();

            session()->flash('success', 'Selected entries have been deleted!');

            return redirect()->route('core.users.archives');
        } else {
            session()->flash('success', 'No selected entries to delete.');

            return redirect()->route('core.users.archives');
        }
    }

    public function batchExport(Request $request)
    {
        $request->validate([
            'filename' => 'required|string|max:40',
            'bulkids' => 'nullable',
          ]);

        $filename = $request->filename;
        if ($request->bulkids) {
            $entityids = explode(',', $request->bulkids);
            $entities = collect([]);
            foreach ($entityids as $entityid) {
                $entity = User::select(
                    'first_name',
                    'last_name',
                    'suffix',
                    'email',
                    'phone',
                    'birthday',
                    'bio'
                )->where('id', '=', $entityid)->first();
                $entities->push($entity);
            }
        } else {
            $entities = User::select(
                'first_name',
                'last_name',
                'suffix',
                'email',
                'phone',
                'birthday',
                'bio'
            )->get();
        }
        //   (new FastExcel($entities))->download($filename.'.xlsx');
        return (new FastExcel($entities))->download($filename . '.xlsx');
    }

    public function batchExportToPdf(Request $request)
    {
        $filename = $request->filename;
        if ($request->bulkids) {
            $entityids = explode(',', $request->bulkids);
            $users = collect([]);
            foreach ($entityids as $entityid) {
                $entity = User::select(
                    'first_name',
                    'last_name',
                    'suffix',
                    'email',
                    'phone',
                    'birthday',
                    'bio'
                )->where('id', '=', $entityid)->first();
                $users->push($entity);
            }
        } else {
            $users = User::select(
                'first_name',
                'last_name',
                'suffix',
                'email',
                'phone',
                'birthday',
                'bio'
            )->get();
        }

        $pdf = PDF::loadView('templates.pdf.user-Pdf-Template', compact('users'));

        return $pdf->download($request->filename . '.pdf');
    }

    public function sendRecover(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if ($user->two_factor_recovery_codes) {
            $details = json_decode(decrypt($user->two_factor_recovery_codes));

            dispatch(new SendRecoveryEmail($request->email, $details));

            session()->flash('success', 'Recovery Codes has been sent to the user!');

            return redirect()->back();
        } else {
            session()->flash('warning', 'This user did not have 2FA enabled!');

            return redirect()->back();
        }
    }

    public function retrieve($uuid)
    {
        $user = User::whereUuid($uuid)->firstOrFail();
        if ($user->avatar != null) {
            $pathToFile = getDynamicFile($user->avatar);

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }
}
