<?php

namespace App\Livewire\Core\JournalEntry\Form;

use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntry;
use App\Models\Core\Settings\JournalEntrySetting;
use App\Models\Customer;
use App\Models\Vendor;
use Illuminate\Support\Str;
use Livewire\Component;

class JournalEntryLineRepeater extends Component
{
    public $total_debit = 0;

    public $total_credit = 0;

    public $itemArray = [];

    public $model;

    public $hasCustomer;

    public $hasVendor;

    public $shared = [];

    public $isOutflowModel = false;

    public $isInflowGovModel = false;

    public $isGeneral = false;

    public $expenseTypes = [];

    public $showProject = false;

    public $projectOptions = [];

    public $editableProject = false;

    public function mount($journal_entry_id, $model, $hasCustomer, $hasVendor, $shared = [], $isOutflowModel = false, $isInflowGovModel = false, $expenseTypes = [], $showProject = false, $projectOptions = [], $editableProject = false, $isGeneral = false)
    {
        $this->isOutflowModel = (bool) $isOutflowModel;
        $this->isInflowGovModel = (bool) $isInflowGovModel;
        $this->isGeneral = (bool) $isGeneral;
        $this->expenseTypes = is_array($expenseTypes) ? $expenseTypes : collect($expenseTypes)->toArray();
        $this->shared = is_array($shared) ? $shared : [];
        $this->showProject = (bool) $showProject;
        $this->projectOptions = is_array($projectOptions) ? $projectOptions : collect($projectOptions)->toArray();
        $this->editableProject = (bool) $editableProject;
        $this->model = $model;
        $this->hasCustomer = $hasCustomer;
        $this->hasVendor = $hasVendor;
        if ($journal_lines = old('journal_lines')) {
            $this->itemArray = collect($journal_lines)->map(function ($row) {
                $row['uid'] = $row['uid'] ?? (string) Str::uuid();
                if (filled($row['debit'] ?? null)) {
                    $row['debit'] = $this->formatMoney($row['debit']);
                }
                if (filled($row['credit'] ?? null)) {
                    $row['credit'] = $this->formatMoney($row['credit']);
                }

                return $row;
            })->toArray();
            $this->calculateTotals();
        } elseif ($journal_entry_id) {
            $this->loadEntryLineData($journal_entry_id);
        } else {
            // Generate at least two items
            $this->addrowDefault();
            $this->addrowDefault();

            try {
                $documentType = $this->model?->document_type;
                $setting = $documentType
                    ? JournalEntrySetting::forOrganization(auser()->organization->id)
                        ->forDocumentType($documentType)
                        ->first(['default_debit_chart_of_account_id', 'default_credit_chart_of_account_id'])
                    : null;
            } catch (\Throwable $e) {
                $setting = null;
            }

            if ($setting?->default_debit_chart_of_account_id) {
                $this->itemArray[0]['account_id'] = $setting->default_debit_chart_of_account_id;
            }

            if ($setting?->default_credit_chart_of_account_id) {
                $this->itemArray[1]['account_id'] = $setting->default_credit_chart_of_account_id;
            }
        }

    }

    public function loadEntryLineData($journal_entry_id)
    {
        $journal_entry = JournalEntry::with('lines')
            ->findOrFail($journal_entry_id);

        $this->itemArray = $journal_entry->lines->map(function ($item) {
            $customerId = $item->customer?->id;
            $vendorId = $item->vendor?->id;

            return [
                'id' => $item->id,
                'uid' => (string) Str::uuid(),
                'account_id' => $item->chartOfAccount->id,
                // 'remarks' => $item->remarks,
                'relate_id' => $customerId ?? ($vendorId ?? 'na-selected'),
                'customer_id' => $customerId ?? 'na-selected',
                'vendor_id' => $vendorId ?? 'na-selected',
                'debit' => $item->debit > 0 ? $this->formatMoney($item->debit) : null,
                'credit' => $item->credit > 0 ? $this->formatMoney($item->credit) : null,
            ];
        })->toArray();

        $this->calculateTotals();
    }

    public function addrowDefault()
    {
        // $this->resetValidation();
        $this->itemArray[] = [
            'uid' => (string) Str::uuid(),
            'account_id' => '',
            // 'remarks' => '',
            'relate_id' => null,
            'customer_id' => null,
            'vendor_id' => null,
            'debit' => null,
            'credit' => null,
        ];
    }

    public function removeItem($index)
    {
        // $this->resetValidation();
        unset($this->itemArray[$index]);
        // $this->itemArray = array_values($this->itemArray);
        $this->calculateTotals();
    }

    public function updatedItemArray()
    {
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $total_debit = 0;
        $total_credit = 0;
        foreach ($this->itemArray as $key => $item) {
            $debit = floatval(str_replace(',', '', (string) ($item['debit'] ?? 0)));
            $credit = floatval(str_replace(',', '', (string) ($item['credit'] ?? 0)));
            $total_debit += $debit;
            $total_credit += $credit;
        }
        $this->total_debit = $total_debit;
        $this->total_credit = $total_credit;
    }

    private function formatMoney($value): string
    {
        return number_format((float) str_replace(',', '', (string) $value), 2, '.', ',');
    }

    public function render()
    {
        $coas = ChartAccount::defaultOrder()
            ->organizationWide()
            ->whereIsLeaf()
            ->get();

        $customer_options = [];
        $vendor_options = [];

        if ($this->hasCustomer || $this->isGeneral) {
            $customer_options = Customer::organizationWide()
                ->get()
                ->map(function ($item) {
                    return [
                        'value' => $item->id,
                        'label' => $item->entry,
                    ];
                });
        }

        if ($this->hasVendor || $this->isGeneral) {
            $vendor_options = Vendor::organizationWide()
                ->get()
                ->map(function ($item) {
                    return [
                        'value' => $item->id,
                        'label' => $item->entry,
                    ];
                });
        }

        $account_options = $this->flattenChartAccounts($coas);

        return view('livewire.core.journal-entry.form.journal-entry-line-repeater', [
            'account_options' => $account_options,
            'customer_options' => $customer_options,
            'vendor_options' => $vendor_options,
        ]);
    }

    private function flattenChartAccounts($nodes, $prefix = '')
    {
        $result = [];

        foreach ($nodes as $node) {
            $code = $node->display_code ?: '';
            $result[] = [
                'value' => $node->id,
                'label' => trim($prefix.($code ? $code.' — ' : '').Str::limit($node->label_name, 50)),
            ];

            if ($node->children && $node->children->isNotEmpty()) {
                $childPrefix = ''; // use "—" or "│  " for hierarchy effect
                $result = array_merge($result, $this->flattenChartAccounts($node->children, $childPrefix));
            }
        }

        return $result;
    }
}
