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

    public $type = 'create';
    public $depth;
    // public $hasParent = false;

    public function mount($id = null, $depth = null)
    {
        $this->depth = $depth;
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
                    ->withDepth()
                    ->when($this->depth, function($query) use($depth) {
                        $targetDepth = $depth - 1;
                        $query->having('depth', $targetDepth);
                    })
                    ->get();
            $include = $depth != null ? false : true;
            if ($include) {
                $coas = $coas->toTree();
            }
            $this->chartAccounts = $this->flattenChartAccounts(nodes: $coas, includeChildrens: $include);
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
            // $this->hasParent = !is_null($coa->parent_id);
            $this->dispatch('refresh_selected', $this->parent_id);
            // $this->dispatch('updateParent_id', $this->hasParent);
        }
        else {
            $this->coa_id = null;
            $this->name = null;
            $this->description = null;
            $this->parent_id = "";
            $coas = ChartAccount::defaultOrder()
                ->organizationWide()
                ->get()
                ->toTree();
            
            $this->chartAccounts = $this->flattenChartAccounts($coas);
        }
        $this->dispatch('render_select2');
    }

    private function flattenChartAccounts($nodes, $prefix = '', $includeChildrens = true)
    {
        $result = [];

        foreach ($nodes as $node) {
            $result[] = [
                'value' => $node->id,
                'label' => $prefix . $node->label_name,
            ];
            

            if ($node->children && $node->children->isNotEmpty() && $includeChildrens) {
                $childPrefix = $prefix . '— '; // use "—" or "│  " for hierarchy effect
                $result = array_merge($result, $this->flattenChartAccounts($node->children, $childPrefix));
            }
        }

        return $result;
    }

    public function render()
    {
        $this->dispatch('render_select2');
        return view('livewire.core.chart-account.modal-form.form-input');
    }
}
