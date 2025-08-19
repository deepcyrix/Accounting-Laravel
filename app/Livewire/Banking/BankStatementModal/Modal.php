<?php

namespace App\Livewire\Banking\BankStatementModal;

use Livewire\Component;

class Modal extends Component
{
    public $bankAcct;

    protected $page = 1;

    protected $perPage = 2;

    protected $hasMore = true; // Flag to check if there are more notifications to load

    public function mount($bankAcct)
    {
        $this->bankAcct = $bankAcct;
    }

    public function render()
    {
        $this->hasMore = true;
        $statements = $this->bankAcct
            ->bankStatements()
            ->whereHas('attachments')
            ->latest('date')
            ->paginate($this->perPage, ['*'], null, $this->page);

        if ($statements->count() < 2) {
            $this->hasMore = false;
        }

        return view(
            'livewire.banking.bank-statement-modal.modal',
            [
                'statements' => $statements,
                'page' => $this->page,
                'perPage' => $this->perPage,
                'hasMore' => $this->hasMore
            ]
        );
    }
}
