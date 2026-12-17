<?php

namespace App\Livewire\Outflows\SliTransactions;

use App\Http\Requests\Outflows\SliTransactionStoreRequest;
use App\Models\Outflows\SliTransaction;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;
use Livewire\WithPagination;

class Table extends Component
{
    use WithPagination;

    private const FIELDS = [
        ['name' => 'taxable_month', 'label' => 'Taxable Month', 'type' => 'date'],
        ['name' => 'sequence_number', 'label' => 'Sequence #', 'type' => 'number'],
        ['name' => 'import_entry_number', 'label' => 'Import Entry Number', 'type' => 'text'],
        ['name' => 'assessment_release_date', 'label' => 'Assessment/Release Date', 'type' => 'date'],
        ['name' => 'registered_name', 'label' => 'Registered Name', 'type' => 'text'],
        ['name' => 'importation_date', 'label' => 'Importation Date', 'type' => 'date'],
        ['name' => 'country_of_origin', 'label' => 'Country of Origin', 'type' => 'text'],
        ['name' => 'amount_total_landed_cost', 'label' => 'Amount of Total Landed Cost', 'type' => 'amount'],
        ['name' => 'amount_dutiable_value', 'label' => 'Amount of Dutiable Value', 'type' => 'amount'],
        ['name' => 'amount_charges_before_release_from_customs', 'label' => 'Amount of Charges Before Release from Customs', 'type' => 'amount'],
        ['name' => 'amount_taxable_imports', 'label' => 'Amount of Taxable Imports', 'type' => 'amount'],
        ['name' => 'amount_exempt_imports', 'label' => 'Amount of Exempt Imports', 'type' => 'amount'],
        ['name' => 'amount_vat', 'label' => 'Amount of VAT', 'type' => 'amount'],
        ['name' => 'or_number', 'label' => 'OR Number', 'type' => 'text'],
        ['name' => 'vat_payment_date', 'label' => 'Date of VAT Payment', 'type' => 'date'],
    ];

    private const AMOUNT_FIELDS = [
        'amount_total_landed_cost',
        'amount_dutiable_value',
        'amount_charges_before_release_from_customs',
        'amount_taxable_imports',
        'amount_exempt_imports',
        'amount_vat',
    ];

    public string $search = '';

    public array $createForm = [];

    public array $updates = [];

    public ?int $selectedDeleteId = null;

    public string $selectedDeleteCode = '';

    public ?string $feedback = null;

    public string $feedbackType = 'success';

    public function mount(): void
    {
        Gate::authorize('viewAny', SliTransaction::class);
        $this->createForm = $this->emptyForm();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        Gate::authorize('create', SliTransaction::class);
        $this->resetErrorBag();

        $data = $this->validatedForm($this->createForm, 'createForm');
        $transaction = new SliTransaction($data);
        $transaction->organization_id = auth()->user()->active_organization_id;
        $transaction->creator_id = auth()->id();
        $transaction->save();

        $this->createForm = $this->emptyForm();
        $this->resetPage();
        $this->setFeedback('SLI transaction created successfully.');
    }

    public function update(int $id): void
    {
        $transaction = SliTransaction::organizationWide()->findOrFail($id);
        Gate::authorize('update', $transaction);
        $this->resetErrorBag();

        if ($transaction->bankTransactions()->exists()) {
            $this->setFeedback('Unreconcile this SLI transaction before editing it.', 'warning');

            return;
        }

        $data = $this->validatedForm($this->updates[$id] ?? [], 'updates.'.$id);
        $transaction->update($data);
        $transaction->refresh();
        $this->updates[$id] = $this->formValues($transaction);
        $this->setFeedback('SLI transaction updated successfully.');
    }

    public function prepareDelete(int $id): void
    {
        $transaction = SliTransaction::organizationWide()->findOrFail($id);
        Gate::authorize('delete', $transaction);

        if ($transaction->bankTransactions()->exists()) {
            $this->setFeedback('Unreconcile this SLI transaction before deleting it.', 'warning');

            return;
        }

        $this->selectedDeleteId = $transaction->id;
        $this->selectedDeleteCode = $transaction->code;
    }

    public function deleteSelected(): void
    {
        if ($this->selectedDeleteId === null) {
            $this->setFeedback('Select an SLI transaction to delete.', 'warning');

            return;
        }

        $transaction = SliTransaction::organizationWide()->findOrFail($this->selectedDeleteId);
        Gate::authorize('delete', $transaction);

        if ($transaction->bankTransactions()->exists()) {
            $this->setFeedback('Unreconcile this SLI transaction before deleting it.', 'warning');
            $this->selectedDeleteId = null;
            $this->selectedDeleteCode = '';

            return;
        }

        $transaction->delete();
        unset($this->updates[$transaction->id]);
        $this->selectedDeleteId = null;
        $this->selectedDeleteCode = '';
        $this->setFeedback('SLI transaction deleted successfully.');
    }

    public function render(): View
    {
        $transactions = SliTransaction::organizationWide()
            ->withExists('bankTransactions')
            ->search($this->search)
            ->orderByDesc('taxable_month')
            ->orderBy('sequence_number')
            ->paginate(25);

        foreach ($transactions as $transaction) {
            if (! \array_key_exists($transaction->id, $this->updates)) {
                $this->updates[$transaction->id] = $this->formValues($transaction);
            }
        }

        return view('livewire.outflows.sli-transactions.table', [
            'transactions' => $transactions,
            'fields' => self::FIELDS,
            'amountFields' => self::AMOUNT_FIELDS,
        ]);
    }

    private function emptyForm(): array
    {
        return array_fill_keys(array_column(self::FIELDS, 'name'), '');
    }

    private function formValues(SliTransaction $transaction): array
    {
        $values = [];

        foreach (self::FIELDS as $field) {
            $value = $transaction->{$field['name']};

            if ($field['type'] === 'date') {
                $values[$field['name']] = $value?->format('Y-m-d') ?? '';
            } elseif ($field['type'] === 'amount') {
                $values[$field['name']] = $value === null ? '' : number_format((float) $value, 2, '.', ',');
            } else {
                $values[$field['name']] = $value ?? '';
            }
        }

        return $values;
    }

    private function validatedForm(array $form, string $prefix): array
    {
        foreach (self::AMOUNT_FIELDS as $field) {
            $value = $form[$field] ?? null;
            $form[$field] = \is_string($value) ? str_replace(',', '', trim($value)) : $value;
            if ($form[$field] === '') {
                $form[$field] = null;
            }
        }

        $request = new SliTransactionStoreRequest;
        $rules = [];
        $messages = [];
        $attributes = [];

        foreach ($request->rules() as $field => $fieldRules) {
            $rules[$prefix.'.'.$field] = $fieldRules;
        }

        foreach ($request->messages() as $key => $message) {
            if (str_starts_with($key, '*.')) {
                $messages[$prefix.'.*.'.substr($key, 2)] = $message;
            } else {
                $messages[$prefix.'.'.$key] = $message;
            }
        }

        foreach (self::FIELDS as $field) {
            $attributes[$prefix.'.'.$field['name']] = $field['label'];
        }

        $payload = [];
        data_set($payload, $prefix, $form);

        $validated = Validator::make($payload, $rules, $messages, $attributes)->validate();

        return data_get($validated, $prefix);
    }

    private function setFeedback(string $message, string $type = 'success'): void
    {
        $this->feedback = $message;
        $this->feedbackType = $type;
    }
}
