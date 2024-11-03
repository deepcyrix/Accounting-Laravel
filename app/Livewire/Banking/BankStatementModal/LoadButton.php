<?php

namespace App\Livewire\Banking\BankStatementModal;

use Livewire\Component;

class LoadButton extends Component
{

    public $bankAcct;

    public $page;

    public $perPage;

    public $loadSome;

    public $hasMore = true;

    public function mount($bankAcct, $page = 1, $perPage = 1)
    {
        $this->bankAcct = $bankAcct;
        $this->page = $page + 1; //increment the page
        $this->perPage = $perPage;
        $this->loadSome = false; //show the button
    }

    public function loadMore()
    {
        $this->loadSome = true;
    }

    public function render()
    {
        if ($this->loadSome) {
            $statements = $this->bankAcct
                ->bankStatements()
                ->latest('date')
                ->paginate($this->perPage, ['*'], null, $this->page);

            if ($statements->count() < 2) {
                $this->hasMore = false;
            }

            return view('livewire.banking.bank-statement-modal.modal', [
                'statements' => $statements,
            ]);
        }
        else{
            return view('livewire.banking.bank-statement-modal.load-button');
        }
    }
}
