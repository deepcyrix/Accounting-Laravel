<?php

namespace App\Livewire\Inflows\AcknowledgementReceipt;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Validate;

class CorrectionForm extends Component
{
    public AcknowledgementReceipt $receipt;

    #[Validate('required|exists:users,id', message: 'Please select a user for correction')]
    public $correctionUserId = '';

    #[Validate('required|date_format:Y-m-d\TH:i', message: 'Please provide a valid date and time')]
    public $correctionDate = '';

    #[Validate('nullable|string|max:500', message: 'Correction reason must not exceed 500 characters')]
    public $correctionReason = '';

    public $userOptions = [];

    public function mount(AcknowledgementReceipt $receipt)
    {
        $this->receipt = $receipt;
        $this->correctionDate = now()->format('Y-m-d\TH:i');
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

    public function submitCorrection()
    {
        $this->validate();

        session()->flash('success', 'Correction submitted successfully!');
        $this->reset(['correctionUserId', 'correctionDate', 'correctionReason']);
    }

    public function render()
    {
        return view('livewire.inflows.acknowledgement-receipt.correction-form');
    }
}
