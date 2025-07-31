<?php

namespace App\Livewire\Core\Organization;

use App\Models\Organization;
use Livewire\Component;
use Livewire\Attributes\On;

class ProfileTabs extends Component
{
    public Organization $organization;
    public string $activeTab = '';

    public function mount(Organization $organization)
    {
        $this->organization = $organization;
        
        if (request()->has('tab')) {
            $this->switchTab(request('tab'));
        }
    }

    #[On('switchTab')]
    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.core.organization.profile-tabs');
    }
}
