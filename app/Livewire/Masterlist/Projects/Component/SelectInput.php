<?php

namespace App\Livewire\Masterlist\Projects\Component;

use App\Models\Project;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

class SelectInput extends Component
{

    public $options;
    public $req;
    public $notDisabled;
    public $note;
    public $defaultValue;
    public $is_customer_dependent = false;
    public $customerId; // For Progress Billing Invoice
    public $selectedValue;

    public function mount($req = false, $notDisabled = true, $note = null, $defaultValue = null, $is_customer_dependent = false)
    {
        $this->req = $req;
        $this->notDisabled = $notDisabled;
        $this->note = $note;
        $this->defaultValue = $defaultValue;
        $this->is_customer_dependent = $is_customer_dependent;
    }

    public function queryOptions($customer_id = null)
    {
        $is_customer_dependent = $this->is_customer_dependent;
        $options = Project::organizationWide()
            ->select(['id', 'name', 'code', 'created_at'])
            ->where('is_active', true)
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->when($is_customer_dependent, function($query) use($customer_id) {
                $query->whereHas('customers', function($q) use($customer_id) {
                    $q->where('customer_id', $customer_id);
                });
                $query->where('has_progress_billing', true);
            })
            ->orderBy('created_at')
            ->get()
            ->unique('name')
            ->sortByDesc(function($project) {
                // Ensures the data ending with 00000 is first
                return Str::endsWith($project->code, '00000') ? 1 : 0;
            })
            ->pluck('name', 'id')
            ->toArray();

        return $options;
    }

    #[On('fetchProject')]
    public function fetchProject($project_id)
    {
        $project = Project::select('amount')->find($project_id);
        $this->dispatch(
            'project_amount',
            id: $project_id,
            amount: $project?->amount
        );
        $this->dispatch('render_select2');
    }

    #[On('customer_id')]
    public function receiveCustomerId($customer_id)
    {
        $this->customerId = $customer_id;
        $this->options = $this->queryOptions($customer_id);
        if ($this->defaultValue) {
            $this->dispatch('fetchProject', project_id: $this->defaultValue);
        }
        $this->dispatch('render_select2');
        // $this->skipRender(); // Prevent re-rendering on Select2
    }


    public function render()
    {
        if (!$this->is_customer_dependent) {
            $this->options = $this->queryOptions();
        }
        else {
            $this->options = $this->queryOptions($this->customerId);
        }

        return view('livewire.masterlist.projects.component.select-input', [
            // 'options' => $options
        ]);
    }
}