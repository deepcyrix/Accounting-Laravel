<?php

namespace App\Livewire\Masterlist\Projects\Component;

use App\Models\Customer;
use App\Models\Project;
use Livewire\Component;

class ContractInfoCard extends Component
{

    public $project_code;

    public function mount($project_code)
    {
        $this->project_code = $project_code;
    }

    public function render()
    {
        $cipher = encrypt($this->project_code);
        $project = Project::organizationWide()
            ->where('code', $this->project_code)
            ->first();

        $invoices = $project->invoices()?->categoryWide('progress-billing')->paginate(10);
        $invoicesx = $project->invoices()?->categoryWide('progress-billing')->get();
        if ($invoices) {
            $invoices->setCollection($invoices->groupBy('project'));
        }

        $totalPaidEx = 0;
        $totalPaidVat = 0;
        foreach ($invoicesx as $invoice) {
            if ($invoice->vat != 0) {
                $amount = $invoice->histories?->sum('amount');
                $result = $amount * (12 / 112);
            } else {
                $result = $invoice->vat;
            }
            $totalPaidVat += $result;

            if ($invoice->vat != 0) {
                $amount = $invoice->histories?->sum('amount');
                $vat = $amount * (12 / 112);
                $result = $amount - $vat;
            } else {
                $result = $invoice->ptd;
            }
            $totalPaidEx += $result;
        }

        $customers = Customer::select('id', 'code', 'first_name', 'last_name', 'company_name')
            ->organizationWide()
            ->get();

        return view('livewire.masterlist.projects.component.contract-info-card', [
            'cipher' => $cipher,
            'customers' => $customers,
            'project' => $project,
            'invoicesx' => $invoicesx,
            'totalPaidVat' => $totalPaidVat,
            'totalPaidEx' => $totalPaidEx,
        ]);
    }
}
