<?php

namespace App\Livewire\Masterlist\Projects\Outflows;

use App\Helpers\CollectionHelper;
use App\Models\Project;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class PaymentRequestCardList extends Component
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
                'paymentRequests'
            ])
            ->first();

        $data = $project->paymentRequests->sortByDesc('req_payment_date');
        $payment_requests = CollectionHelper::paginate($data, 10);

        return view('livewire.masterlist.projects.outflows.payment-request-card-list', [
            'payment_requests' => $payment_requests
        ]);
    }
}
