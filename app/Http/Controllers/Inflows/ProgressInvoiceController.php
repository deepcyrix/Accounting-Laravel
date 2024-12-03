<?php

namespace App\Http\Controllers\Inflows;

use App\Http\Requests\BulkActionsRequest;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\SalesOrder;
use App\Models\Project;
use App\Models\TaxCode;
use App\Policies\ProgressBillingInvoicePolicy;
use Illuminate\Http\Request;


class ProgressInvoiceController extends BaseInvoiceController
{
    public function __construct()
    {
        $this->setModuleName('progress-billing-invoices');
    }

    protected $moduleClass = Invoice::class;

    protected $kbModulePlural;

    protected $ucModulePlural;

    protected $ucModuleSingle;

    protected $lcModuleSingle;

    protected $projectPercents = 0;

    protected function setModuleName($kbModulePlural)
    {
        $this->kbModulePlural = $kbModulePlural;
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
        $this->lcModuleSingle = strtolower($this->ucModuleSingle);
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userside = userside();
        $moduleGroup = $isView ? "inflows.$this->kbModulePlural" : $this->kbModulePlural;

        return "$userside.$moduleGroup.$redirect";
    }

    private function getOrganization()
    {
        return auser()->organization;
    }

    public function edit($cipher)
    {
        $organization = $this->getOrganization();
        $invoice = $this->moduleClass::with('invoiceItems.itemBreakdowns', 'invoiceItems.contractTerm')
            ->whereCode(decrypt($cipher))
            ->first();
        $this->authorize('update', [ProgressBillingInvoicePolicy::class, $invoice]);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Update $this->ucModuleSingle for $organization->name"],
        ];

        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();
        $orders = SalesOrder::organizationWide()->get();
        $taxcodes = TaxCode::all();
        $taxcodes->prepend(['id' => 0, 'atc_entry' => 'Select..']);

        return view(
            $this->getReturnPath('edit', 1),
            compact('breadcrumbs', 'organization', 'orders', 'taxcodes', 'customers', 'projects', 'invoice')
        );
    }

    public function forceDelete($id)
    {
        $invoice = $this->moduleClass::organizationWide()
            ->with([
                'invoiceItems' => function ($query) {
                    $query->withTrashed();
                }
            ])
            ->withTrashed()
            ->where('id', $id)->firstOrFail();
        $this->authorize('force-delete', [ProgressBillingInvoicePolicy::class, $invoice]);

        // foreach ($invoice->invoiceItems as $item){
        //     $item->load('contractTerm');
        //     if($item->contractTerm){
        //         $contractTerm = $item->contractTerm;
        //         $contractTerm->invoice_id = null;
        //         $contractTerm->invoice_item_id = null;
        //         $contractTerm->save();
        //     }
        // }
        $invoice->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('force-delete-any', ProgressBillingInvoicePolicy::class);
        $bulkids = explode(',', $request->bulkids);
        $invoices = Invoice::withTrashed()->find($bulkids);
        foreach ($invoices as $invoice) {
            foreach ($invoice->invoiceItems as $item){
                if($item->contractTerm){
                    $item->contractTerm->invoice_id = null;
                    $item->contractTerm->invoice_item_id = null;
                    $item->contractTerm->save();
                }
            }
            $invoice->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=ProgressBilling_Invoice-{$data['invoice']->code}.pdf",
        ]);

    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=ProgressBilling_Invoice-{$data['invoice']->code}.pdf",
        ]);

    }
}
