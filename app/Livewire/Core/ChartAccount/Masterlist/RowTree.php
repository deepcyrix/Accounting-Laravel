<?php

namespace App\Livewire\Core\ChartAccount\Masterlist;

use App\Models\Core\ChartAccount;
use Livewire\Component;

class RowTree extends Component
{
    public ChartAccount $chart_account;
    public $allChartAccounts;
    public int $level = 0;

    public function render()
    {
        $childrens = collect([]);
        if ($this->chart_account->children->isNotEmpty()) {
            foreach($this->chart_account->children as $children) {
                $childrens->push($children);
            }
        }

        return view('livewire.core.chart-account.masterlist.row-tree',[
            'childrens' => $childrens,
        ]);
    }
}
