<?php

namespace App\Http\Controllers\Deep;

use App\Actions\Fortify\PasswordValidationRules;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\InvitationProcessRequest;
use App\Jobs\SendInvitationEmail;
use App\Jobs\SendWelcomeEmail;
use App\Mail\InvitationCreated;
use App\Models\Invitation;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Notifications\WelcomeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    use PasswordValidationRules;

    public function index(Request $request)
    {
        $this->authorize('view-any', Invitation::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'User Invitations'],
        ];

        $search = $request->get('search', '');
        $invitations = Invitation::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.invitations.table', compact('invitations'));
        }

        return view('deep.invitations.index', compact('breadcrumbs', 'invitations', 'search'));
    }

    public function destroy($id)
    {
        Gate::authorize('delete-users');
        $inv = Invitation::findOrFail($id);
        $inv->delete();
        session()->flash('success', 'User invitation has been deleted!');

        return redirect()->route('deep.invitations.index');
    }

    public function process(InvitationProcessRequest $request)
    {
        do {
            $token = Str::random(16);
        } while (Invitation::where('token', $token)->first());

        $details = Invitation::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'position' => $request->position,
            'roles' => implode(', ', $request->roles),
            'organizations' => implode(', ', $request->organizations),
            'token' => $token,
        ]);

        dispatch(new SendInvitationEmail($details->email, $details));

        if (request()->has('cipher')) {
            $organization = Organization::find($request->organizations[0]);

            return redirect()->route('deep.organizations.users', encrypt($organization->code))->withSuccess('User has been invited to organization!');
        } else {
            return redirect()->route('deep.users.index')
                ->withSuccess('New user has been invited!');
        }
    }

    public function resend($token)
    {
        Gate::authorize('create-users');
        $details = Invitation::where('token', $token)->first();
        if ($details) {
            dispatch(new SendInvitationEmail($details->email, $details));

            return redirect()->route('deep.invitations.index')
                ->with('success', 'Invitation has been resent!');
        } else {
            return redirect()->route('deep.invitations.index')
                ->with('danger', 'No details to resend.');
        }
    }

    public function resendAll(Request $request)
    {
        $invitations = Invitation::latest()->get();
        foreach ($invitations as $invitation) {
            $details = $invitation;
            dispatch(new SendInvitationEmail($invitation->email, $details));
        }

        return redirect()->route('deep.invitations.index')
            ->with('success', 'Resent all invitations!');
    }

    public function bulkResend(Request $request)
    {
        if ($request->bulkids) {
            $bulkids = explode(',', $request->bulkids);
            $invitations = Invitation::wherein('id', $bulkids)->get();
            foreach ($invitations as $invitation) {
                Mail::to($invitation->email)->send(new InvitationCreated($invitation));
            }
            session()->flash('success', 'Selected entries have been resent!');

            return redirect()->back();
        } else {
            session()->flash('danger', 'No selected entries.');

            return redirect()->back();
        }
    }

    public function accept($token)
    {
        if (! $invitation = Invitation::where('token', $token)->first()) {
            abort(404);
        }

        return view('auth.complete', compact('invitation'));
    }

    public function complete(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|min:2',
            'last_name' => 'required|string|min:2',
            'password' => $this->passwordNoConfirmRules(),
            'email' => 'required|exists:mysql2.invitations,email|unique:mysql2.users',
        ]);
        $invitation = Invitation::whereEmail($request->email)->first();
        if ($invitation) {
            DB::beginTransaction();

            try {

                $user = User::create([
                    'first_name' => $invitation->first_name ?? $request->first_name,
                    'last_name' => $invitation->last_name ?? $request->last_name,
                    'email' => $invitation->email,
                    'bio' => $invitation->position,
                    'password' => bcrypt($request->password),
                    'confirmation_code' => md5(uniqid(mt_rand(), true)),
                    'confirmed' => true,
                    'email_verified_at' => now(),
                    'type' => 'clientend',
                    'uuid' => Str::uuid(),
                ]);
                $organizations = explode(', ', $invitation->organizations);

                if (count($organizations) > 1) {
                    foreach ($organizations as $organization) {
                        $user->organizations()->attach($organization);
                    }
                    $user->active_organization_id = $organization;
                    $user->save();
                } else {
                    $user->organizations()->attach($organizations[0]);
                    $user->active_organization_id = $organizations[0];
                    $user->save();
                }

                setPermissionsTeamId($user->active_organization_id);
                $rolex = explode(', ', $invitation->roles);
                $roles = Role::wherein('id', $rolex)->pluck('name');
                foreach ($user->organizations as $organization) {
                    setPermissionsTeamId($organization->id);
                    foreach ($roles as $roleName) {
                        $role = \App\Models\Role::where('name', $roleName)->whereActiveOrganizationId($organization->id)->first();
                        if ($role) {
                            $user->assignRole($role);
                        }
                    }
                }

                $user->markEmailAsVerified();
                $invitation->delete();
                DB::commit();

                // dispatch(new SendWelcomeEmail($user->email, $user));
                SendWelcomeEmail::dispatch($user->email, $user)
                    ->onConnection('redis')
                    ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_emails');
                Notification::send($user, new WelcomeNotification($user));

                return redirect()->route('login')
                    ->withSuccess('Profile Completed successfully! You can now login.');
            } catch (\Throwable $e) {
                DB::rollBack();

                \Illuminate\Support\Facades\Log::error(
                    "Error Completing Invitation {$e->getMessage()}",
                    ['stack' => $e->getTraceAsString()]
                );

                return redirect()->route('login')
                    ->withDanger('Something went wrong while completing your profile. Please try again. If the issue continues, please contact your system administrator.');
            }

        }
    }
}
