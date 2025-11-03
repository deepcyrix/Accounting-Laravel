<?php

namespace App\Livewire\Core\ChartAccount\Masterlist;

use App\Models\Core\ChartAccount;
use Livewire\Component;

class ListTable extends Component
{
    public function render()
    {
        $chart_accounts = ChartAccount::organizationWide()
            ->whereNull('parent_id')
            ->with('childrens')
            ->paginate(10);

        return view('livewire.core.chart-account.masterlist.list-table', [
            'chart_accounts' => $chart_accounts,
        ]);
    }
}
