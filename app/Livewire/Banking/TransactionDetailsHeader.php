<?php

namespace App\Livewire\Banking;

use Livewire\Component;

class TransactionDetailsHeader extends Component
{

    public $activeTab = 'transaction_details_form_tab';

    public $cipher;

    public $bankAcct;

    protected $listeners = [
        'setTransactionDetailsFormTab' => 'setTransactionDetailsFormTab',
        'setTransactionReconDetailsTab' => 'setTransactionReconDetailsTab',
        'setTransactionActivityLogTab' => 'setTransactionActivityLogTab',
    ];

    public function mount($bankAcct)
    {
        $this->bankAcct = $bankAcct;
    }

    public function setTransactionDetailsFormTab($cipher = null)
    {
        $this->activeTab = 'transaction_details_form_tab';
        $this->cipher = $cipher;
        $this->dispatch('setCipher', $cipher);
    }

    public function setTransactionReconDetailsTab($cipher = null)
    {
        $this->activeTab = 'transaction_recon_details_tab';
        $this->cipher = $cipher;
        $this->dispatch('setCipher', $cipher);
    }

    public function setTransactionActivityLogTab($cipher = null)
    {
        $this->activeTab = 'transaction_activity_log_tab';
        $this->cipher = $cipher;
        $this->dispatch('setCipher', $cipher);
    }

    public function render()
    {
        return view(
            'livewire.banking.transaction-details-header', 
            [
                'activeTab' => $this->activeTab,
            ]
        );
    }
}
