<?php

namespace App\Livewire\Outflows\PaymentRequest;

use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\ProjectCashAdvance;
use Livewire\Attributes\On; 
use Livewire\Component;

class ProjectCashAdvanceSelect extends Component
{

    public $caid;
    public $model_type;

    public $model;
    public $model_classname = null;
    public $form_type;

    public function mount($caid = null, $model_type = null, $form_type = 'create')
    {
        $this->caid = $caid;
        $this->model_type = $model_type;
        $this->model = null;
        $this->form_type = $form_type;

        if ($this->caid && $this->model_type) {
            $code = decrypt($this->caid);
            $this->model_classname = $this->model_type ? decrypt($this->model_type) : null;

            if ($this->model_classname == 'ProjectCashAdvance') {
                $modelTypeMapping = [
                    // 'CashAdvance' => CashAdvance::class,
                    'ProjectCashAdvance' => ProjectCashAdvance::class,
                ];

                if (!array_key_exists($this->model_classname, $modelTypeMapping)) {
                    session()->flash('danger', "Cannot create PaymentRequest for this entry.");
                    return redirect()->route('portal.payment-requests.index');
                }

                $model = $modelTypeMapping[$this->model_classname]::whereCode($code)
                    ->with([
                        'projectBudgetItems',
                        'project'
                    ])
                    ->first();

                if ($this->form_type == 'create') {
                    if (!$model || $model->payment_request_id !== null || !in_array($model->latestStatus->name, ['submitted', 'uploaded'])) {
                        session()->flash('danger', "Cannot create PaymentRequest for this entry.");
                        return redirect()->route('portal.payment-requests.index');
                    }
                }

                $this->model = $model;
                if ($this->model) {
                    // $this->dispatch('fetch_project_details', $this->model);
                }
            }
        }
    }

    #[On('fetch_model_project_details')]
    public function fetchModelDetails($id, $model_classname)
    {
        $this->skipRender(); 
        if ($model_classname == 'ProjectCashAdvance') {
            $modelTypeMapping = [
                // 'CashAdvance' => CashAdvance::class,
                'ProjectCashAdvance' => ProjectCashAdvance::class,
            ];
            $model = $modelTypeMapping[$model_classname]::where('id',$id)
                ->with([
                    'projectBudgetItems',
                    'project'
                ])
                ->first();
            if ($model) {
                $this->dispatch('fetch_project_details', $model);
            }
        }
    }

    public function render()
    {
        $form_type = $this->form_type;
        $projectCashAdvances = ProjectCashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status){
                $query_status->where('name', 'uploaded');
            })
            ->when($form_type, function($query) use($form_type) {
                if ($form_type == 'edit' && $this->model?->id) {
                    $query->whereNull('payment_request_id');
                    $query->orWhere('id', $this->model->id);
                }
                if ($form_type == 'create') {
                    $query->whereNull('payment_request_id');
                }
            })
            // ->whereNull('payment_request_id')
            ->get();

        return view('livewire.outflows.payment-request.project-cash-advance-select',[
            'model' => $this->model,
            'projectCashAdvances' => $projectCashAdvances
        ]);
    }
}
