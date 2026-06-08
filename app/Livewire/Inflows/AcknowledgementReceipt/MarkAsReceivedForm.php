<?php

namespace App\Livewire\Inflows\AcknowledgementReceipt;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Validate;

class MarkAsReceivedForm extends Component
{
    public AcknowledgementReceipt $receipt;

    #[Validate('required|exists:users,id', message: 'Please select a user who received the document')]
    public $selectedUserId = '';

    #[Validate('nullable|date_format:Y-m-d\TH:i', message: 'Please provide a valid date and time')]
    public $receivedDate = '';

    public $userOptions = [];

    public function mount(AcknowledgementReceipt $receipt)
    {
        $this->receipt = $receipt;
        $this->receivedDate = now()->format('Y-m-d\TH:i');
        $this->loadUserOptions();
    }

    public function loadUserOptions()
    {
        // Load users from the organization
        $organization = $this->receipt->organization;
        $users = $organization
            ->users()
            ->where('is_active', true)
            ->orderBy('first_name')
            ->get()
            ->mapWithKeys(fn($user) => [$user->id => $user->first_name . ' ' . $user->last_name . ' (' . $user->email . ')'])
            ->toArray();

        $this->userOptions = $users;
    }

    public function render()
    {
        return view('livewire.inflows.acknowledgement-receipt.mark-as-received-form');
    }
}
