<?php

namespace App\Livewire\Core\ChartAccount\ModalForm;

use App\Models\Core\ChartAccount;
use Livewire\Attributes\On; 
use Livewire\Component;


class FormInput extends Component
{
    public $coa_id;
    public $chartAccounts = [];
    public $name;
    public $description;
    public $parent_id = "";
    // public $color = '#206bc4';

    public $type = 'create';
    public $hasParent = false;

    public function mount($id = null)
    {
        if ($id) {
            $coa = ChartAccount::find(decrypt($id));
            $coas = ChartAccount::defaultOrder()
                ->organizationWide()
                ->where('id', '!=', $coa->id)
                ->get()
                ->toTree();
            $this->chartAccounts = $this->flattenChartAccounts($coas);
        } else{
            $coas = ChartAccount::defaultOrder()
                    ->organizationWide()
                    ->get()
                    ->toTree();
            $this->chartAccounts = $this->flattenChartAccounts($coas);
        }
    }

    #[On('updateParent_id')]
    public function updatedHasParent($value)
    {
        $this->dispatch('render_select2');
        if ($value == true) {
            $this->dispatch('enable_parent_select');
            $this->dispatch('refresh_disable', false);
        }
        else {
            $this->dispatch('disable_parent_select');
            $this->dispatch('refresh_disable', true);
        }
    }

    #[On('loadForm')]
    public function typeForm($type, $id = null)
    {
        // $this->skipRender();
        $this->type = $type;
        if ($id) {
            $coa = ChartAccount::find(decrypt($id));
            $this->coa_id = $coa->id;
            // Exclude current chart of account from the list
            $this->chartAccounts = ChartAccount::defaultOrder()
                ->organizationWide()
                ->where('id', '!=', $coa->id)
                ->get()
                ->toTree();
            $this->name = $coa->label_name;
            $this->description = $coa->description;

            $this->parent_id = $coa->parent_id ?? "";
            $this->hasParent = !is_null($coa->parent_id);
            $this->dispatch('refresh_selected', $this->parent_id);
            $this->dispatch('updateParent_id', $this->hasParent);

            // $this->color = $coa->color;
        }
        else {
            $this->coa_id = null;
            $this->name = null;
            $this->description = null;
            $this->parent_id = "";
            // $this->color =  '#206bc4';
            $coas = ChartAccount::defaultOrder()
                ->organizationWide()
                ->get()
                ->toTree();
            
            $this->chartAccounts = $this->flattenChartAccounts($coas);
        }
        $this->dispatch('render_select2');
    }

    private function flattenChartAccounts($nodes, $prefix = '')
    {
        $result = [];

        foreach ($nodes as $node) {
            $result[] = [
                'value' => $node->id,
                'label' => $prefix . $node->label_name,
            ];
            

            if ($node->children && $node->children->isNotEmpty()) {
                $childPrefix = $prefix . '— '; // use "—" or "│  " for hierarchy effect
                $result = array_merge($result, $this->flattenChartAccounts($node->children, $childPrefix));
            }
        }
        // dump($result);
        return $result;
    }

    public function render()
    {
        $this->dispatch('render_select2');
        return view('livewire.core.chart-account.modal-form.form-input');
    }
}
