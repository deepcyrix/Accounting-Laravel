<?php

namespace App\Livewire\Core\JournalEntry\Table;

use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
use App\Models\Customer;
use App\Models\Project;
use App\Models\Vendor;
use App\Services\Core\JournalEntry\JournalEntryLineService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Shared journal-entry editing logic for every surface that renders a
 * journal entry inline (card editor and flat grid rows).
 *
 * Child components implement render() and keep their own layout.
 */
abstract class JournalEntryEditor extends Component
{
    private const EDITABLE_STATUSES = ['Draft', 'For Review', 'For Posting', 'Posted'];

    private const QUARTER_OPTIONS = [
        'q1' => 'Q1 (Jan - Mar)',
        'q2' => 'Q2 (Apr - Jun)',
        'q3' => 'Q3 (Jul - Sep)',
        'q4' => 'Q4 (Oct - Dec)',
    ];

    protected const VAT_CATEGORY_OPTIONS = [
        'domestic_purchase_of_goods' => 'Domestic Purchase of Goods',
        'domestic_purchase_of_services' => 'Domestic Purchase of Services',
        'purchases_not_qualified_for_input_vat' => 'Purchases Not Qualified For Input VAT',
        'importations_of_goods' => 'Importation of Goods',
        'others' => 'Others',
        'non_deductible' => 'Non-Deductible',
    ];

    protected const DEDUCTIBILITY_OPTIONS = [
        'deductible' => 'Deductible',
        'non_deductible' => 'Non-Deductible',
    ];

    public int $journalEntryId;

    public string $moduleLabel = '';

    public bool $archived = false;

    public bool $editing = false;

    public array $draft = [];

    public array $lineDrafts = [];

    public ?string $editError = null;

    public ?string $editSuccess = null;

    public function startEdit(): void
    {
        $this->editError = null;
        $this->editSuccess = null;
        $this->resetValidation();

        $entry = $this->journalEntry();
        if (! $this->canEdit($entry)) {
            $this->editError = 'You do not have permission to edit this journal entry, or its status is read-only.';

            return;
        }

        foreach ($this->fieldDefinitions($entry) as $field => $definition) {
            $value = $field === 'project_id'
                ? $entry->project_id
                : $entry->{$field};

            if ($definition['type'] === 'date') {
                $value = $value?->format('Y-m-d');
            }

            $this->draft[$field] = $value;
        }

        $this->lineDrafts = $entry->lines()
            ->orderBy('id')
            ->get()
            ->mapWithKeys(fn (JournalEntryLine $line) => [
                $line->id => [
                    'chart_of_account_id' => $line->chart_of_account_id,
                    'customer_id' => $line->customer_id,
                    'vendor_id' => $line->vendor_id,
                    'counterparty' => $line->customer_id ? ('customer:'.$line->customer_id) : ($line->vendor_id ? ('vendor:'.$line->vendor_id) : null),
                    'debit' => (string) $line->debit,
                    'credit' => (string) $line->credit,
                ],
            ])
            ->all();

        $this->editing = true;
        $this->dispatch('je-card-editing.'.$this->journalEntryId, editing: true);
    }

    public function cancelEdit(): void
    {
        $this->editing = false;
        $this->draft = [];
        $this->lineDrafts = [];
        $this->editError = null;
        $this->resetValidation();
        $this->dispatch('je-card-editing.'.$this->journalEntryId, editing: false);
    }

    #[On('taskSelectChanged')]
    public function updateLineSelect(array $data): void
    {
        if (isset($data[0]) && is_array($data[0])) {
            $data = $data[0];
        }

        $pattern = '/^je-card-'.$this->journalEntryId.'-line-(\d+)-(account|vendor|counterparty)$/';
        if (! preg_match($pattern, (string) ($data['name'] ?? ''), $matches)) {
            // Header-level expense type select (TaskSelect).
            $headerPattern = '/^je-card-'.$this->journalEntryId.'-expense-type$/';
            if (preg_match($headerPattern, (string) ($data['name'] ?? ''))) {
                $value = $data['value'] ?? null;
                $this->draft['expense_type'] = $value === '' ? null : $value;

                return;
            }

            // Header-level project select (TaskSelect).
            $projectPattern = '/^je-card-'.$this->journalEntryId.'-project$/';
            if (preg_match($projectPattern, (string) ($data['name'] ?? ''))) {
                $value = $data['value'] ?? null;
                $this->draft['project_id'] = $value === '' ? null : $value;

                return;
            }

            return;
        }

        $lineId = $matches[1];
        if (! array_key_exists($lineId, $this->lineDrafts)) {
            return;
        }

        $field = match ($matches[2]) {
            'account' => 'chart_of_account_id',
            'vendor' => 'vendor_id',
            'counterparty' => 'counterparty',
            default => null,
        };
        if (! $field) {
            return;
        }
        $value = $data['value'] ?? null;
        $this->lineDrafts[$lineId][$field] = $value === '' ? null : $value;
    }

    public function saveEdit(): void
    {
        $this->editError = null;
        $this->editSuccess = null;
        $this->resetValidation();

        $entry = $this->journalEntry();
        if (! $this->canEdit($entry)) {
            $this->editError = 'You do not have permission to edit this journal entry, or its status is read-only.';

            return;
        }

        $rules = [];
        $fieldDefinitions = $this->fieldDefinitions($entry);

        foreach ($fieldDefinitions as $field => $definition) {
            if ($field === 'project_id' && $this->isServiceBilling($entry)) {
                continue;
            }

            $rules["draft.{$field}"] = match ($field) {
                'journal_date' => ['required', 'date'],
                'project_id' => ['nullable', 'integer'],
                'tax_date', 'receipt_date' => ['nullable', 'date'],
                'vat_quarter_filled', 'itr_quarter', 'ewt_quarter' => [
                    'nullable',
                    'in:'.implode(',', array_keys(self::QUARTER_OPTIONS)),
                ],
                'vat_category' => [
                    'nullable',
                    'in:'.implode(',', array_keys(self::VAT_CATEGORY_OPTIONS)),
                ],
                'deductibility' => ['nullable', 'in:deductible,non_deductible'],
                'description' => ['nullable', 'string', 'max:5000'],
                default => ['nullable', 'string', 'max:255'],
            };
        }

        $existingLines = $entry->lines()->get()->keyBy('id');
        if (array_diff(array_keys($this->lineDrafts), $existingLines->keys()->all()) ||
            array_diff($existingLines->keys()->all(), array_keys($this->lineDrafts))) {
            $this->addError('lineDrafts', 'The journal entry lines changed. Cancel and reopen the editor before saving.');

            return;
        }

        foreach ($this->lineDrafts as &$lineDraft) {
            if (! is_array($lineDraft)) {
                continue;
            }
            $counterparty = $lineDraft['counterparty'] ?? null;
            if (is_string($counterparty) && str_starts_with($counterparty, 'customer:')) {
                $lineDraft['customer_id'] = (int) substr($counterparty, strlen('customer:'));
                $lineDraft['vendor_id'] = null;
            } elseif (is_string($counterparty) && str_starts_with($counterparty, 'vendor:')) {
                $lineDraft['vendor_id'] = (int) substr($counterparty, strlen('vendor:'));
                $lineDraft['customer_id'] = null;
            } elseif (array_key_exists('counterparty', $lineDraft) && ($counterparty === '' || $counterparty === null || $counterparty === 'na-selected')) {
                $lineDraft['customer_id'] = null;
                $lineDraft['vendor_id'] = null;
            }
        }
        unset($lineDraft);

        foreach ($this->lineDrafts as $lineId => $lineDraft) {
            $rules["lineDrafts.{$lineId}.chart_of_account_id"] = ['required', 'integer'];
            $rules["lineDrafts.{$lineId}.customer_id"] = ['nullable', 'integer'];
            $rules["lineDrafts.{$lineId}.vendor_id"] = ['nullable', 'integer'];
            $rules["lineDrafts.{$lineId}.debit"] = ['nullable', 'numeric', 'min:0'];
            $rules["lineDrafts.{$lineId}.credit"] = ['nullable', 'numeric', 'min:0'];
        }

        foreach ($this->lineDrafts as &$lineDraft) {
            if (! is_array($lineDraft)) {
                continue;
            }
            foreach (['debit', 'credit'] as $amountField) {
                if (is_string($lineDraft[$amountField] ?? null)) {
                    $lineDraft[$amountField] = str_replace(',', '', $lineDraft[$amountField]);
                }
            }
        }
        unset($lineDraft);

        try {
            $validated = $this->validate($rules);
        } catch (ValidationException $exception) {
            $this->editError = collect($exception->errors())->flatten()->first();

            return;
        }

        $attributes = $validated['draft'];
        $lineDrafts = $validated['lineDrafts'] ?? [];

        if (array_key_exists('project_id', $attributes) && ! empty($attributes['project_id']) &&
            ! Project::organizationWide()->whereKey($attributes['project_id'])->exists()) {
            $this->addError('draft.project_id', 'Select a project in your active organization.');

            return;
        }

        $accountIds = collect($lineDrafts)->pluck('chart_of_account_id')->unique();
        if (ChartAccount::organizationWide()->whereIn('id', $accountIds)->count() !== $accountIds->count()) {
            $this->addError('lineDrafts', 'Select chart accounts in your active organization.');

            return;
        }

        $customerIds = collect($lineDrafts)->pluck('customer_id')->filter()->unique();
        if (Customer::organizationWide()->whereIn('id', $customerIds)->count() !== $customerIds->count()) {
            $this->addError('lineDrafts', 'Select customers in your active organization.');

            return;
        }

        $vendorIds = collect($lineDrafts)->pluck('vendor_id')->filter()->unique();
        if (Vendor::organizationWide()->whereIn('id', $vendorIds)->count() !== $vendorIds->count()) {
            $this->addError('lineDrafts', 'Select vendors in your active organization.');

            return;
        }

        DB::beginTransaction();

        try {
            if ($lineDrafts) {
                app(JournalEntryLineService::class)->updateLines($entry, $lineDrafts);
            }

            $entry->fill($attributes);
            $entry->save();
            DB::commit();
        } catch (ValidationException $exception) {
            DB::rollBack();
            $this->editError = collect($exception->errors())->flatten()->first();

            return;
        } catch (\Throwable $exception) {
            DB::rollBack();
            report($exception);
            $this->editError = 'Unable to save the journal entry. No changes were made.';

            return;
        }

        $this->editing = false;
        $this->draft = [];
        $this->lineDrafts = [];
        $this->editSuccess = 'Card fields updated.';
        $this->dispatch('je-card-editing.'.$this->journalEntryId, editing: false);
        $this->dispatch('je-totals-updated', [
            'journalEntryId' => $entry->id,
            'debit' => (float) $entry->debit_amount,
            'credit' => (float) $entry->credit_amount,
        ]);
    }

    protected function journalEntry(): JournalEntry
    {
        $query = JournalEntry::organizationWide()
            ->with(['latestStatus', 'project', 'journable', 'categories', 'lines.chartOfAccount', 'lines.customer', 'lines.vendor'])
            ->whereKey($this->journalEntryId);

        if ($this->archived) {
            $query->withTrashed();
        }

        return $query->firstOrFail();
    }

    protected function canEdit(JournalEntry $entry): bool
    {
        return ! $this->archived
            && ! $entry->trashed()
            && in_array($entry->latestStatus->name ?? null, self::EDITABLE_STATUSES, true)
            && Gate::allows('update', $entry);
    }

    protected function editorViewData(): array
    {
        $entry = $this->journalEntry();

        return [
            'journalEntry' => $entry,
            'fields' => $this->fieldDefinitions($entry),
            'canEdit' => $this->canEdit($entry),
            'isServiceBilling' => $this->isServiceBilling($entry),
            'bankRecons' => $entry->bank_recons,
            'projects' => $this->editing && ! $this->isServiceBilling($entry)
                ? Project::organizationWide()->orderBy('name')->get(['id', 'name'])
                : collect(),
            'accountOptions' => $this->editing ? $this->accountOptions() : [],
            'customerOptions' => $this->editing ? $this->customerOptions() : [],
            'vendorOptions' => $this->editing ? $this->vendorOptions() : [],
            'counterpartyOptions' => $this->editing ? $this->counterpartyOptions() : [],
            'expenseAccountOptions' => $this->editing ? $this->expenseAccountOptions() : [],
            'hasCustomer' => $entry->lines()->whereNotNull('customer_id')->exists(),
            'hasVendor' => $entry->lines()->whereNotNull('vendor_id')->exists(),
        ];
    }

    protected function fieldDefinitions(JournalEntry $entry): array
    {
        $universalFields = [
            'journal_date' => ['label' => 'Posting Date', 'type' => 'date'],
            'tax_date' => ['label' => 'Tax Date', 'type' => 'date'],
            'project_id' => ['label' => 'Project', 'type' => 'relation'],
            'description' => ['label' => 'Description', 'type' => 'string'],
            'remarks' => ['label' => 'Remarks', 'type' => 'string'],
            'supporting_document' => ['label' => 'Supporting Document', 'type' => 'string'],
            'vat_quarter_filled' => [
                'label' => 'VAT Qtr',
                'type' => 'option',
                'options' => self::QUARTER_OPTIONS,
            ],
            'itr_quarter' => [
                'label' => 'ITR Qtr',
                'type' => 'option',
                'options' => self::QUARTER_OPTIONS,
            ],
            'ewt_quarter' => [
                'label' => 'EWT Qtr',
                'type' => 'option',
                'options' => self::QUARTER_OPTIONS,
            ],
        ];

        $outflowFields = [
            'receipt_date' => ['label' => 'Receipt Date', 'type' => 'date'],
            'vat_category' => [
                'label' => 'VAT Category',
                'type' => 'option',
                'options' => self::VAT_CATEGORY_OPTIONS,
            ],
            'deductibility' => [
                'label' => 'Deductibility',
                'type' => 'option',
                'options' => self::DEDUCTIBILITY_OPTIONS,
            ],
            'expense_type' => ['label' => 'Expense Type', 'type' => 'string'],
        ];

        $inflowFields = [
            'government_number' => ['label' => 'Government Number', 'type' => 'string'],
        ];

        $outflowModules = [
            'PaymentRequest', 'CashAdvance', 'ProjectCashAdvance',
            'CashVoucher', 'CheckVoucher', 'PettyCashVoucher',
            'TelexVoucher', 'Voucher', 'BudgetAllocationPeriod', 'BudgetAllocation',
        ];

        $inflowModules = [
            'Invoice', 'AcknowledgementReceipt', 'OtherInflowPeriod', 'OtherInflow',
        ];

        $basename = $entry->journable_type ? class_basename($entry->journable_type) : null;
        $extraFields = match (true) {
            $entry->journable === null, $basename === 'BankTransaction' => array_merge($outflowFields, $inflowFields),
            in_array($basename, $outflowModules, true) => $outflowFields,
            in_array($basename, $inflowModules, true) => $inflowFields,
            default => [],
        };

        return array_merge($universalFields, $extraFields);
    }

    private function accountOptions(): array
    {
        return ChartAccount::defaultOrder()
            ->organizationWide()
            ->whereIsLeaf()
            ->get(['id', 'code', 'account_code', 'label_name'])
            ->mapWithKeys(fn (ChartAccount $account) => [
                $account->id => trim(($account->display_code ? $account->display_code.' — ' : '').Str::limit($account->label_name, 50)),
            ])
            ->all();
    }

    private function customerOptions(): array
    {
        return Customer::organizationWide()
            ->orderBy('id')
            ->get()
            ->map(fn (Customer $customer) => [
                'value' => $customer->id,
                'label' => $customer->entry,
            ])
            ->all();
    }

    private function vendorOptions(): array
    {
        return Vendor::organizationWide()
            ->orderBy('id')
            ->get()
            ->mapWithKeys(fn (Vendor $vendor) => [
                $vendor->id => $vendor->entry,
            ])
            ->all();
    }

    private function counterpartyOptions(): array
    {
        $options = [];

        foreach (Vendor::organizationWide()->orderBy('id')->get() as $vendor) {
            $options['vendor:'.$vendor->id] = '[Vendor] '.($vendor->entry ?? '');
        }

        foreach (Customer::organizationWide()->orderBy('id')->get() as $customer) {
            $options['customer:'.$customer->id] = '[Customer] '.($customer->entry ?? '');
        }

        return $options;
    }

    private function expenseAccountOptions(): array
    {
        $expenseLeaves = ChartAccount::defaultOrder()
            ->organizationWide()
            ->whereIsLeaf()
            ->withDepth()
            ->get()
            ->filter(fn (ChartAccount $account) => $account->getRootCategoryCode() === 5000);

        $maxDepth = $expenseLeaves->max('depth');

        return $expenseLeaves
            ->filter(fn (ChartAccount $account) => $account->depth === $maxDepth)
            ->mapWithKeys(fn (ChartAccount $account) => [
                $account->label_name => trim(($account->display_code ? $account->display_code.' — ' : '').Str::limit($account->label_name, 50)),
            ])
            ->all();
    }

    private function isServiceBilling(JournalEntry $entry): bool
    {
        return $entry->document_type === 'Service Billing';
    }
}
