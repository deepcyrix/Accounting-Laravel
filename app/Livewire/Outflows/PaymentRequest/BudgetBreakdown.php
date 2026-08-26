<?php

namespace App\Livewire\Outflows\PaymentRequest;

use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\ProjectCashAdvance;
use Livewire\Component;
use Livewire\Attributes\On; 

class BudgetBreakdown extends Component
{
    public $items;
    public $budget_amt;

    public function mount()
    {
        $this->items = collect([]);
    }


    #[On('budget_breakdown')]
    public function fetchBudgetBreakdown($id = null, $model_classname = null)
    {
        if ($id && $model_classname) {
            $modelTypeMapping = [
                'CashAdvance' => CashAdvance::class,
                'ProjectCashAdvance' => ProjectCashAdvance::class,
            ];
            $relationship = match ($model_classname) {
                'CashAdvance' => 'cashAdvanceBudgetItems',
                'ProjectCashAdvance' => 'projectBudgetItems',
                default => null,
            };
            if (!array_key_exists($model_classname, $modelTypeMapping)) {
                session()->flash('danger', "Cannot create PaymentRequest for this entry.");
                return redirect()->route('portal.payment-requests.index');
            }
            $model = $modelTypeMapping[$model_classname]::where('id',$id)
                    ->with($relationship)
                    ->first();
            $this->budget_amt = $model?->budget_amt;
            // $this->dispatch('amount-updated', total: $this->budget_amt);
            $this->items = collect([]);
            if ($relationship && $model?->$relationship) {
                foreach ($model->$relationship as $item) {
                    $this->items->push([
                        'budget_item' => $item->budget_item,
                        'purpose'     => $item->purpose,
                        'budget_amt'  => $item->budget_amt,
                    ]);
                }
            }
            // dump($this->items);
        }
    }

    public function render()
    {
        return view('livewire.outflows.payment-request.budget-breakdown');
    }
}
