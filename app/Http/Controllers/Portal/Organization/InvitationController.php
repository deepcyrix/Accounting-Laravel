<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Jobs\SendInvitationEmail;
use App\Mail\InvitationCreated;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InvitationController extends Controller
{
    public function index(Request $request)
    {
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => route('portal.organization.users'), 'name' => 'Users'],
            ['name' => 'Invitations'],
        ];

        $search = $request->get('search', '');
        $invitations = Invitation::search($search)
            ->where('organizations', 'LIKE', '%'.auser()->active_organization_id.'%')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.organization.invitations.table', compact('invitations'));
        }

        return view('portal.organization.invitations.index', compact('breadcrumbs', 'invitations', 'search'));
    }

    public function rsend($token)
    {
        $details = Invitation::where('token', $token)->first();
        if ($details) {
            // dispatch(new SendInvitationEmail($details->email, $details));
            SendInvitationEmail::dispatch($details->email, $details)
                ->onConnection('redis')
                ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_emails');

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
            // dispatch(new SendInvitationEmail($invitation->email, $details));
            SendInvitationEmail::dispatch($details->email, $details)
                ->onConnection('redis')
                ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_emails');
        }

        return redirect()->route('portal.organization.invitations.index')
            ->withSuccess('Resent all invitations!');
    }

    public function bulkResend(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        $invitations = Invitation::wherein('id', $bulkids)->get();
        foreach ($invitations as $invitation) {
            Mail::to($invitation->email)->send(new InvitationCreated($invitation));
        }

        return redirect()
            ->route('portal.organization.invitations.index')
            ->withSuccess('Selected entries have been resent!');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        $invitations = Invitation::find($bulkids);

        foreach ($invitations as $invitation) {
            $invitation->delete();
        }

        return redirect()
            ->route('portal.organization.invitations.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function destroy($id)
    {
        $entity = Invitation::findOrFail($id);
        // $this->authorize('delete', $entity, Invitation::class);
        $entity->delete();

        return redirect()
            // ->route($this->getReturnPath('index'))
            ->route('portal.organization.invitations.index')
            ->withSuccess('Successfully deleted Invitation');
    }
}
