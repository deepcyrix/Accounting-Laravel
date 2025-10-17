<?php

namespace App\Livewire\Masterlist\Projects\Inflows;

use App\Helpers\CollectionHelper;
use App\Models\Project;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class AcknowledgementReceiptCardList extends Component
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
                'acknowledgementReceipts'
            ])
            ->first();

        $data = $project->acknowledgementReceipts->sortByDesc('received_date');
        $receipts = CollectionHelper::paginate($data, 10);

        return view('livewire.masterlist.projects.inflows.acknowledgement-receipt-card-list', [
            'receipts' => $receipts
        ]);
    }
}
