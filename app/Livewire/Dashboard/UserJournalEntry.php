<?php

namespace App\Livewire\Dashboard;

use App\Models\Core\JournalEntry;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class UserJournalEntry extends Component
{

    use WithPagination;
    use WithoutUrlPagination;

    public function render()
    {
        $organization = auser()->organization;
        $journalEntries = JournalEntry::where('organization_id', $organization->id)
            ->with('statusFlags')
            ->whereHas('latestStatus', function($query_status) {
                // $query_status->where('name', '!=', 'Posted');
                // $query_status->where('name', '!=', 'Draft');
            })
            ->orderBy('journal_date', 'desc')
            ->paginate(5);


        return view('livewire.dashboard.user-journal-entry', [
            'journalEntries' => $journalEntries
        ]);
    }
}
