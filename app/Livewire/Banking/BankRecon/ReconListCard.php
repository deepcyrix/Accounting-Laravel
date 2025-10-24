<?php

namespace App\Livewire\Banking\BankRecon;

use Livewire\Component;
use Illuminate\Database\Eloquent\Model;

class ReconListCard extends Component
{
    public Model $model; // The parent model (e.g., PaymentRequest, Invoice, etc.)
    public $recons = [];

    public function mount(Model $model)
    {
        $this->model = $model;

        // Load recons via bankTransactions → bankRecon
        $this->recons = $model->bankTransactions()
            ->with(['bankRecon', 'bankRecon.bankAccount'])
            ->get()
            ->map(function ($transaction) {
                return [
                    'code' => $transaction->bankRecon?->code,
                    'link' => route('portal.bank-recons.show', encrypt($transaction->bankRecon?->code)) ?? '#',
                    'allocated_amount' => number_format($transaction->pivot->allocated_amount, 2),
                    // 'bank_name' => $transaction->bankRecon?->bankAccount?->name ?? 'N/A',
                    'recon_date' => $transaction?->date ?? null,
                ];
            })
            ->filter(fn($item) => !empty($item['code'])) // only valid recons
            ->values();

    }

    public function render()
    {
        return view('livewire.banking.bank-recon.recon-list-card');
    }
}
