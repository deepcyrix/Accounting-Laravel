<?php

namespace App\Livewire\Inflows\AcknowledgementReceipt;

use App\Models\Banking\BankAccount;
use Livewire\Component;

class BankDetailsSelector extends Component
{
    public string $name = 'bank_id';
    public ?int $selectedBankAccountId = null;
    public string $selectedOption = '';
    public string $bankName = '';
    public string $branch = '';
    public string $reference = '';

    public function mount(?int $selectedBankAccountId = null, string $name = 'bank_id')
    {
        $this->name = $name;
        $this->selectedBankAccountId = $selectedBankAccountId;

        if ($selectedBankAccountId) {
            $this->applySelection($selectedBankAccountId);
        }
    }

    public function updatedSelectedOption(?string $selection): void
    {
        if (empty($selection)) {
            $this->resetSelection();
            return;
        }

        $account = BankAccount::query()->with('bank')->find($selection);

        if (!$account) {
            $this->resetSelection();
            return;
        }

        $this->applySelection($account->id);
    }

    public function render()
    {
        return view('livewire.inflows.acknowledgement-receipt.bank-details-selector', [
            'options' => $this->getOptions(),
        ]);
    }

    protected function getOptions(): array
    {
        return BankAccount::organizationWide()
            ->with('bank')
            // ->where('is_active', true)
            ->orderBy('label')
            ->orderBy('account_number')
            ->get()
            ->mapWithKeys(fn (BankAccount $account) => [
                $account->id => $this->formatOption($account),
            ])
            ->toArray();
    }

    protected function applySelection(int $accountId): void
    {
        $account = BankAccount::query()->with('bank')->find($accountId);

        if (!$account) {
            $this->resetSelection();
            return;
        }

        $this->selectedBankAccountId = $account->id;
        $this->selectedOption = (string) $account->id;
        $this->bankName = $account->bank?->name ?? 'Bank';
        $this->branch = $account->label ?: ($account->bank?->name ?? '');
        $this->reference = $this->formatReference($account);
    }

    protected function resetSelection(): void
    {
        $this->selectedBankAccountId = null;
        $this->selectedOption = '';
        $this->bankName = '';
        $this->branch = '';
        $this->reference = '';
    }

    protected function formatOption(BankAccount $account): string
    {
        $bankName = $account->bank?->name ?? 'Bank';
        $reference = $this->formatReference($account);

        if ($account->label) {
            return $bankName . ' - ' . $account->label . ' (' . $reference . ')';
        }

        return $bankName . ' - ' . $reference;
    }

    protected function formatReference(BankAccount $account): string
    {
        $rawValue = $account->account_number ?? '';

        if ($rawValue === '') {
            return 'N/A';
        }

        try {
            return substr(decrypt($rawValue), 0, 20);
        } catch (\Throwable $e) {
            return (string) $rawValue;
        }
    }
}
