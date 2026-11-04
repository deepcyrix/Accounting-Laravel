<?php

namespace App\Livewire\Masterlist\Projects\Inflows;

use App\Helpers\CollectionHelper;
use App\Models\Project;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ProgressBillingInvoiceCardList extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $project_code;

    public function mount($project_code)
    {
        $this->project_code = $project_code;
    }

    public function render()
    {
        $project = Project::organizationWide()
            ->where('code', $this->project_code)
            ->with([
                'invoices'
            ])
            ->firstOrFail();

        //Preloaded for Billing and Payment
        $termDrafts = collect([]);
        $terms = $project->terms->filter(function($term) {
            return $term->invoice()->exists();
        });
        foreach ($terms as $term) {
            $invoice = $term->invoice;
            $status = $invoice?->userFacingStatus()->name;
            $record = [
                'invoice' => $invoice,
                'term' => $term,
                'status' => $status,
            ];
            $termDrafts->push($record);
        }

        // $data = $project
        //     ->invoices
        //     ->where('category', '!=', 'progress-billing')
        //     // ->sortByDesc('received_date')
        //     ;

        // $allInvoices = CollectionHelper::paginate($data, 10);

        return view('livewire.masterlist.projects.inflows.progress-billing-invoice-card-list', [
            'termDrafts' => $termDrafts,
            'project' => $project
        ]);
    }
}
