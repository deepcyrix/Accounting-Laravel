<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Jobs\SendInvitationEmail;
use App\Mail\InvitationCreated;
use App\Models\Invitation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class InvitationController extends Controller
{
    public function index(Request $request)
    {
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['link' => route('portal.organization.users'), 'name' => 'Users'],
            ['name' => 'Invitations']
        ];

        $search = $request->get('search', '');
        $invitations = Invitation::search($search)
            ->where('organizations', 'LIKE', '%'. auser()->active_organization_id .'%')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.organization.invitations.table', compact('invitations'));
        }

        return view('portal.organization.invitations.index', compact('breadcrumbs', 'invitations', 'search'));
    }

    public function resend($token)
    {
        $details = Invitation::where('token', $token)->first();
        if ($details) {
            dispatch(new SendInvitationEmail($details->email, $details));

            return redirect()->route('portal.organization.invitations.index')
                ->withSuccess('Invitation has been resent!');
        } else {
            return redirect()->route('portal.organization.invitations.index')
                ->withDanger('No details to resend.');
        }
    }

    public function resendAll(Request $request)
    {
        $invitations = Invitation::latest()->get();
        foreach ($invitations as $invitation) {
            $details = $invitation;
            dispatch(new SendInvitationEmail($invitation->email, $details));
        }

        return redirect()->route('portal.organization.invitations.index')
                ->withSuccess('Resent all invitations!');
    }

    public function bulkResend(Request $request)
    {
        if ($request->bulkids) {
            $bulkids = explode(',', $request->bulkids);
            $invitations = Invitation::wherein('id', $bulkids)->get();
            foreach ($invitations as $invitation) {
                Mail::to($invitation->email)->send(new InvitationCreated($invitation));
            }
            return redirect()->back()
                ->withSuccess('Selected entries have been resent!');
        } else {
            return redirect()->back()
                ->withDanger('No selected entries.');
        }
    }
}
