<?php

namespace App\Http\Controllers\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\DebitNoteStoreRequest;
use App\Models\Activity;
use App\Models\Inflows\DebitNote;
use App\Models\Inflows\DebitNoteItem;
use App\Models\Inflows\Invoice;
use App\Models\StatusFlag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebitNoteController extends Controller
{
    protected $moduleSlug; // e.g. sales-invoices
    protected $moduleTitlePlural; // e.g. Sales Invoices
    protected $moduleTitleSingular; // e.g. Sales Invoice
    protected $moduleLowercaseSingular; // e.g. sales invoice

    protected function setModuleName($moduleSlug)
    {
        $this->moduleSlug = $moduleSlug; // e.g. sales-invoices
        $this->moduleTitlePlural = ucwords(kebabToWords($this->moduleSlug)); // e.g. Sales Invoices
        $this->moduleTitleSingular = singularize($this->moduleTitlePlural); // e.g. Sales Invoice
        $this->moduleLowercaseSingular = strtolower($this->moduleTitleSingular); // e.g. sales invoice
    }

    private function getReturnPath($redirect, $id = null, $isView = false)
    {
        $userside = userside();
        $moduleGroup = $isView ? "inflows.$this->moduleSlug" : $this->moduleSlug;

        return $id ? "$userside.$moduleGroup.$redirect.$id" : "$userside.$moduleGroup.$redirect";
    }

    public function create(Request $request, $invoice_code)
    {
        // $this->authorize('create', $this->getCategoryPolicy());
        $organization = auser()->organization;
        $invoice = Invoice::where('code', decrypt($invoice_code))->firstOrFail();
        $category = "$invoice->category-invoices";
        $this->setModuleName($category);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->moduleTitlePlural],
            ['link' => route($this->getReturnPath('show'), encrypt($invoice->code)), 'name' => "$this->moduleTitleSingular Entry details"],
            ['name' => "Create Debit note for $invoice->code"],
        ];

        $form_type = 'create';
        $action_url = route('portal.debit-notes.store', ['invoice' => encrypt($invoice->id)]);

        return view('portal.inflows.debit-notes.create', compact(
            'breadcrumbs',
            'invoice',
            'organization',
            'form_type',
            'action_url',
        ));
    }

    public function store(DebitNoteStoreRequest $request, $invoice_id)
    {
        // $this->authorize('create', $this->getCategoryPolicy());
        DB::beginTransaction();

        $invoice = Invoice::findOrFail(decrypt($invoice_id));
        $category = "$invoice->category-invoices";
        $this->setModuleName($category);
        try {
            $debit_note = new DebitNote;
            $debit_note->organization_id = auser()->organization->id;
            $debit_note->invoice_id = $invoice->id;
            $debit_note->date = $request->debit_date;
            $debit_note->reason = $request->reason;
            $debit_note->total_amount = $request->total_amount;
            $debit_note->receiver_name = $request->receiver_name;
            $debit_note->receiver_address = $request->receiver_address;
            $debit_note->issuer_first_name = $request->issuer_first_name;
            $debit_note->issuer_last_name = $request->issuer_last_name;
            $debit_note->issuer_title = $request->issuer_title;
            $debit_note->issuer_organization = $request->issuer_organization;
            $debit_note->amount_type = $request->amount_type;
            $debit_note->created_by = auser()->id;
            $debit_note->save();
            $this->storeItems($debit_note, $request);
            $this->setFlags($debit_note, $request, 'created');

            DB::commit();
            return redirect()
                ->route('portal.debit-notes.show', ['invoice' => encrypt($invoice->code),'debit_note' => encrypt($debit_note->code)])
                ->withSuccess("$this->moduleTitleSingular saved!");

        } catch(\Exception $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error(
                "Error Creating Debit Note {$e->getMessage()}",
                [
                    'invoice_id' => $invoice->id ?? null,
                    'user_id' => auser()->id ?? null,
                    'stack' => $e->getTraceAsString()
                ]
            );

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($invoice->code))
                ->withDanger("Something went wrong while saving the {$this->moduleLowercaseSingular}. Please try again. If the issue continues, please contact your system administrator.");
        }

    }

    protected function storeItems($debit_note, $request)
    {
        $repeater_debit_items = json_decode($request->repeater_debit_items);
        $count = $repeater_debit_items ? count($repeater_debit_items) : 0;
        if ($count > 0) {
            $existingIds = [];
            foreach ($repeater_debit_items as $debit_item) {
                $debit_item_model = DebitNoteItem::updateOrCreate(
                    ['id' => $debit_item->id ?? ''],
                    [
                        'organization_id' => $debit_note->organization->id,
                        'debit_note_id' => $debit_note->id,
                        'invoice_id' => $debit_note->invoice->id,
                        'item' => $debit_item->item,
                        'description' => $debit_item->description,
                        'quantity' => $debit_item->quantity,
                        'unit_cost' => $debit_item->unit_cost,
                        'total' => $debit_item->subtotal,
                        'item_id' => $debit_item->item_id,
                    ]
                );
                $existingIds[] = $debit_item_model->id;
            }
            DebitNoteItem::where('debit_note_id', $debit_note->id)
                    ->whereNotIn('id', $existingIds)
                    ->delete();
        }

    }

    private function setFlags($module, $request, $action)
    {
        if ($request->submit_status == 'draft') {
            if(!$module->statusFlags->contains(fn($status) => $status->name === 'Draft')){
                $status = new StatusFlag([
                    'name' => 'Draft',
                    'remarks' => "{$this->moduleTitleSingular} draft {$action}",
                ]);
                $module->statusFlags()->save($status);
            }
            tracelog($module, "draft $action");
            
        } else if ($request->submit_status == 'for_approval') {
            if(!$module->statusFlags->contains(fn($status) => $status->name === 'For Approval')){
                $status = new StatusFlag([
                    'name' => 'For Approval',
                    'remarks' => "{$this->moduleTitleSingular} sent for approval",
                ]);
                $module->statusFlags()->save($status);
            }
            tracelog($module, "{$action} for approval");
        }
        else if ($request->submit_status == 'approve') {
            if(!$module->statusFlags->contains(fn($status) => $status->name === 'Approve')){
                $status = new StatusFlag([
                    'name' => 'Approve',
                    'remarks' => "{$this->moduleTitleSingular} approved",
                ]);
                $module->statusFlags()->save($status);
                tracelog($module, "{$action} approved");
            }
        }
    }

    public function show(Request $request, $invoice_code, $debit_note_id)
    {
        // $this->authorize('view', $this->getCategoryPolicy());
        $organization = auser()->organization;
        $invoice = Invoice::where('code', decrypt($invoice_code))->firstOrFail();
        $category = "$invoice->category-invoices";
        $this->setModuleName($category);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->moduleTitlePlural],
            ['link' => route($this->getReturnPath('show'), encrypt($invoice->code)), 'name' => "$this->moduleTitleSingular Entry details"],
            ['name' => "Debit note for $invoice->code"],
        ];

        $debit_note = DebitNote::where('code', decrypt($debit_note_id))
            ->where('invoice_id', $invoice->id)->firstOrFail();

        $activities = Activity::where('subject_type', DebitNote::class)
            ->where('subject_id', $debit_note->id)
            ->get();

        $statuses = [
            'Draft' => 'Draft',
            'For Approval' => 'For Approval',
            'Approved' => 'Approved',
        ];

        return view('portal.inflows.debit-notes.show', compact(
            'breadcrumbs',
            'invoice',
            'organization',
            'debit_note',
            'statuses',
            'activities',
        ));
    }

    public function edit(Request $request, $invoice_code, $debit_note_code)
    {
        $organization = auser()->organization;
        $invoice = Invoice::where('code', decrypt($invoice_code))->firstOrFail();
        $category = "$invoice->category-invoices";
        $this->setModuleName($category);
        $debit_note = DebitNote::where('code', decrypt($debit_note_code))
            ->where('invoice_id', $invoice->id)
            ->firstOrFail();

        if (in_array($invoice->currentStatus()?->name, ['Fully collected', 'Tax certificate on-hand'])) {
            return redirect()
                ->route('portal.debit-notes.show', ['invoice' => encrypt($invoice->code),'debit_note' => encrypt($debit_note->code)])
                ->withDanger("Invalid action. Invoice has already been fully paid.");
        }

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->moduleTitlePlural],
            ['link' => route($this->getReturnPath('show'), encrypt($invoice->code)), 'name' => "$this->moduleTitleSingular Entry details"],
            ['link' => route('portal.debit-notes.show', ['invoice' => encrypt($invoice->code), 'debit_note' => encrypt($debit_note->code)]), 'name' => "Debit note for $invoice->code"],
            ['name' => "Edit $debit_note->code"],
        ];

        $form_type = 'edit';
        $action_url = route('portal.debit-notes.update', ['invoice' => encrypt($invoice->id), 'debit_note' => encrypt($debit_note->code)]);

        return view('portal.inflows.debit-notes.create', compact(
            'breadcrumbs',
            'invoice',
            'organization',
            'debit_note',
            'form_type',
            'action_url',
        ));
    }

    public function update(DebitNoteStoreRequest $request, $invoice_id, $debit_note_code)
    {
        DB::beginTransaction();

        $invoice = Invoice::findOrFail(decrypt($invoice_id));
        $category = "$invoice->category-invoices";
        $this->setModuleName($category);
        try {
            
            $debit_note = DebitNote::where('code', decrypt($debit_note_code))->firstOrFail();
            // $debit_note->organization_id = auser()->organization->id;
            // $debit_note->invoice_id = $invoice->id;
            $debit_note->date = $request->debit_date;
            $debit_note->reason = $request->reason;
            $debit_note->total_amount = $request->total_amount;
            $debit_note->receiver_name = $request->receiver_name;
            $debit_note->receiver_address = $request->receiver_address;
            $debit_note->issuer_first_name = $request->issuer_first_name;
            $debit_note->issuer_last_name = $request->issuer_last_name;
            $debit_note->issuer_title = $request->issuer_title;
            $debit_note->issuer_organization = $request->issuer_organization;
            // $debit_note->amount_type = $request->amount_type;
            $debit_note->save();
            $this->storeItems($debit_note, $request);
            $this->setFlags($debit_note, $request, 'updated');

            DB::commit();
            return redirect()
                ->route('portal.debit-notes.show', ['invoice' => encrypt($invoice->code),'debit_note' => encrypt($debit_note->code)])
                ->withSuccess("Debit Note saved!");

        } catch(\Exception $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error(
                "Error Updating Debit Note {$e->getMessage()}",
                [
                    'invoice_id' => $invoice->id ?? null,
                    'debit_note_code' => $debit_note_code ?? null,
                    'user_id' => auser()->id ?? null,
                    'stack' => $e->getTraceAsString()
                ]
            );

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($invoice->code))
                ->withDanger("Something went wrong while updating the {$this->moduleLowercaseSingular}. Please try again. If the issue continues, please contact your system administrator.");
        }

    }

    public function forApproval(Request $request, $invoice_code, $debit_note_code)
    {
        $organization = auser()->organization;
        $invoice = Invoice::where('code', decrypt($invoice_code))->firstOrFail();
        $category = "$invoice->category-invoices";
        $this->setModuleName($category);

        $debit_note = DebitNote::where('code', decrypt($debit_note_code))
            ->where('invoice_id', $invoice->id)
            ->firstOrFail();

        if (in_array($invoice->currentStatus()?->name, ['Fully collected', 'Tax certificate on-hand'])) {
            return redirect()
                ->route('portal.debit-notes.show', ['invoice' => encrypt($invoice->code),'debit_note' => encrypt($debit_note->code)])
                ->withDanger("Invalid action. Invoice has already been fully paid.");
        }
        $request->merge([
            'submit_status' => 'for_approval',
        ]);
        $this->setFlags($debit_note, $request, 'save');

        return redirect()
            ->route('portal.debit-notes.show', ['invoice' => encrypt($invoice->code),'debit_note' => encrypt($debit_note->code)])
            ->withSuccess("Debit Note saved for approval!");
    }

    public function approve(Request $request, $invoice_code, $debit_note_code)
    {
        $organization = auser()->organization;
        $invoice = Invoice::where('code', decrypt($invoice_code))->firstOrFail();
        $category = "$invoice->category-invoices";
        $this->setModuleName($category);

        $debit_note = DebitNote::where('code', decrypt($debit_note_code))
            ->where('invoice_id', $invoice->id)
            ->firstOrFail();

            if (in_array($invoice->currentStatus()?->name, ['Fully collected', 'Tax certificate on-hand'])) {
            return redirect()
                ->route('portal.debit-notes.show', ['invoice' => encrypt($invoice->code),'debit_note' => encrypt($debit_note->code)])
                ->withDanger("Invalid action. Invoice has already been fully paid.");
        }

        $request->merge([
            'submit_status' => 'approve',
        ]);
        $this->setFlags($debit_note, $request, '');
        $debit_note->approved();

        switch ($debit_note->amount_type) {
            case 'decrease':
                $invoice->balance -= $debit_note->total_amount;
                break;
            case 'increase':
                $invoice->balance += $debit_note->total_amount;
                break;
            default:
                $invoice->balance -= $debit_note->total_amount;
        }
        $invoice->saveQuietly();


        return redirect()
            ->route('portal.debit-notes.show', ['invoice' => encrypt($invoice->code),'debit_note' => encrypt($debit_note->code)])
            ->withSuccess("$this->moduleTitleSingular has been approved!");
    }

    public function destroy($invoice_code, $debit_note)
    {
        $invoice = Invoice::where('code', decrypt($invoice_code))
            ->firstOrFail();
        $category = "$invoice->category-invoices";
        $this->setModuleName($category);

        $debit_note = DebitNote::where('invoice_id', $invoice->id)
            ->where('code',decrypt($debit_note))
            ->firstOrFail();

        // $this->authorize('delete', [$this->getCategoryPolicy(), $invoice]);
        $debit_note->delete();
        tracelog($debit_note, 'deleted');

        return redirect()
                ->route($this->getReturnPath('show'), encrypt($invoice->code))
                ->withSuccess('Successfully deleted Debit Note!');
    }

}
