<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\FilterUserRequest;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Jobs\SendRecoveryEmail;
use App\Models\User;
use Illuminate\Http\Request;
use PDF;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('read-users');
        $users = User::all();
        // $role = auth()->user()->roles->first()->name;
        // dd($users->roles()->first()->name);
        // dd($role);
        $roles = Role::all();

        return view('core.users.index', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserStoreRequest $request)
    {
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdateRequest $request, $id)
    {
        $this->authorize('update-users');
        $user = User::find($id);
        if ($user->email != $request->email) {
            $user->email_verified_at = null;
            $user->save();
        }
        $user->update($request->validated());
        $exrole = $user->getRoleNames()->first();
        if ($exrole == $request->role) {
        } else {
            $user->removeRole($exrole);
            $user->assignRole($request->role);
        }
        // dd($user);
        // dd($user->getRoleNames()->first());
        session()->flash('success', 'Selected user has been updated!');

        return redirect()->route('core.users.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->authorize('delete-users');
        $user = User::find($id);
        $user->delete();
        session()->flash('success', 'Selected user has been removed!');

        return redirect()->route('core.users.index');
    }

    public function activate($id)
    {
        $this->authorize('update-users');
        $deactivate = 0;
        $activate = 1;

        $account = User::select('id', 'is_active')->find($id);
        $account->is_active = $activate;
        $account->save();
        session()->flash('success', 'Selected user has been activate!');

        return redirect()->route('core.users.index');
    }

    public function deactivate($id)
    {
        $deactivate = 0;

        $account = User::select('id', 'is_active')->find($id);
        $account->is_active = $deactivate;
        $account->save();
        session()->flash('success', 'Selected user has been deactivated!');

        return redirect()->route('core.users.index');
    }

    public function fetch(Request $request)
    {
        $this->authorize('read-users');
        $limit = $request->input('length');
        $start = $request->input('start');
        $search = $request->input('search.value');
        $recordTotal = User::all()->count();

        if (empty($search)) {
            $users = User::limit($limit)->get();
        } else {
            $users = User::where('first_name', 'LIKE', '%' . $search . '%')
                            ->orwhere('last_name', 'LIKE', '%' . $search . '%')
                            ->offset($start)
                            ->limit($limit)
                            ->get();
        }
        $data = [];
        if (!empty($users)) {
            foreach ($users as $user) {
                $dataItem['check'] = trID($user->id);
                $dataItem['id'] = $user->id;
                $dataItem['first_name'] = $user->FullName;
                $dataItem['online_status'] = userOnline($user);
                $dataItem['last_login_at'] = lastLoggedIn($user);
                $dataItem['confirmed'] = YesNo($user->confirmed);
                $dataItem['role'] = $user->getRoleNames()->first();
                $dataItem['position'] = $user->position ?? 'Not set..';
                $dataItem['is_active'] = userStatus($user);
                $dataItem['edit'] = userActions($user);
                $data[] = $dataItem;
            }
        }

        $json_data = [
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => intval($recordTotal),
            'recordsFiltered' => intval($recordTotal),
            'data'            => $data,
        ];

        echo json_encode($json_data);

        // return json_encode($json_data);
    }

    public function filter(FilterUserRequest $filter)
    {
        $roles = $filter->roles;
        $is_active = $filter->is_active;
        $limit = $filter->input('length');
        $start = $filter->input('start');
        $search = $filter->input('search.value');

        if (empty($search)) {
            if (empty($roles)) {
                $users = User::where('is_active', 'LIKE', $is_active)
                            ->limit($limit)
                            ->get();
            } else {
                $users = User::select('*')
                            ->where('is_active', 'LIKE', $is_active)
                            ->Role($roles)
                            ->limit($limit)
                            ->get();
                $recordTotal = User::select('*')->where('is_active', 'LIKE', $is_active)->Role($roles)->get()->count();
            }
        } else {
            if (empty($roles)) {
                $users = User::where('is_active', 'LIKE', $is_active)
                            ->where('first_name', 'LIKE', '%' . $search . '%')
                            ->offset($start)
                            ->limit($limit)
                            ->get();
            } else {
                $users = User::select('*')
                            ->where('is_active', 'LIKE', $is_active)
                            ->where('first_name', 'LIKE', '%' . $search . '%')
                            ->Role($roles)
                            ->offset($start)
                            ->limit($limit)
                            ->get();
                $recordTotal = User::select('*')->where('is_active', 'LIKE', $is_active)->Role($roles)->get()->count();
            }
        }
        // return response()->json([
        //     'data' => $users
        // ]);
        $data = [];
        if (!empty($users)) {
            foreach ($users as $user) {
                $dataItem['check'] = trID($user->id);
                $dataItem['id'] = $user->id;
                $dataItem['first_name'] = $user->FullName;
                $dataItem['last_login_at'] = $user->last_login_at ? $user->last_login_at->diffForHumans() : 'No Login Traced';
                $dataItem['confirmed'] = YesNo($user->confirmed);
                $dataItem['role'] = $user->getRoleNames()->first();
                $dataItem['position'] = $user->position ?? 'Not set..';
                $dataItem['is_active'] = userStatus($user);
                $dataItem['edit'] = userActions($user);
                $data[] = $dataItem;
            }
        }

        $json_data = [
            'draw'            => intval($filter->input('draw')),
            'recordsTotal'    => intval($recordTotal),
            'recordsFiltered' => intval($recordTotal),
            'data'            => $data,
        ];

        echo json_encode($json_data);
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

    public function bulkRestore(Request $request)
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

    public function bulkForceDelete(Request $request)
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

    public function bulkExport(Request $request)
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

    public function bulkExportToPdf(Request $request)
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
            $pathToFile = storage_path('app/avatars/' . $user->avatar);

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }
}
