<?php

namespace App\Livewire\Core\JournalEntry\Form;

use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntry;
use App\Models\Core\Settings\JournalEntrySetting;
use App\Models\Customer;
use App\Models\Vendor;
use Livewire\Component;

class JournalEntryLineRepeater extends Component
{
    public $total_debit = 0;

    public $total_credit = 0;

    public $itemArray = [];

    public $model;

    public $hasCustomer;

    public $hasVendor;

    public function mount($journal_entry_id, $model, $hasCustomer, $hasVendor)
    {
        $this->model = $model;
        $this->hasCustomer = $hasCustomer;
        $this->hasVendor = $hasVendor;
        if ($journal_lines = old('journal_lines')) {
            $this->itemArray = $journal_lines;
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
            return [
                'id' => $item->id,
                'account_id' => $item->chartOfAccount->id,
                // 'remarks' => $item->remarks,
                'relate_id' => $item->customer?->id ?? ($item->vendor?->id ?? 'na-selected'),
                'debit' => $item->debit > 0 ? $item->debit : null,
                'credit' => $item->credit > 0 ? $item->credit : null,
            ];
        })->toArray();

        $this->calculateTotals();
    }

    public function addrowDefault()
    {
        // $this->resetValidation();
        $this->itemArray[] = [
            'account_id' => '',
            // 'remarks' => '',
            'relate_id' => null,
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
            $debit = floatval(str_replace(',', '', $item['debit']));
            $credit = floatval(str_replace(',', '', $item['credit']));
            $total_debit += $debit;
            $total_credit += $credit;
        }
        $this->total_debit = $total_debit;
        $this->total_credit = $total_credit;
    }

    public function render()
    {
        $leaves = ChartAccount::defaultOrder()
            ->organizationWide()
            ->whereIsLeaf()
            ->withDepth() // adds a `depth` attribute to each model in the collection
            ->get();

        // find the maximum depth among the leaf nodes
        $maxDepth = $leaves->max('depth');

        $coas = ChartAccount::defaultOrder()
            ->organizationWide()
            ->withDepth()
            ->having('depth', $maxDepth)
            ->get();

        $customer_options = [];
        $vendor_options = [];

        if ($this->hasCustomer) {
            $customer_options = Customer::organizationWide()
                ->get()
                ->map(function ($item) {
                    return [
                        'value' => $item->id,
                        'label' => $item->entry,
                    ];
                });
        }

        if ($this->hasVendor) {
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
            $result[] = [
                'value' => $node->id,
                'label' => $prefix.$node->label_name,
            ];

            if ($node->children && $node->children->isNotEmpty()) {
                $childPrefix = ''; // use "—" or "│  " for hierarchy effect
                $result = array_merge($result, $this->flattenChartAccounts($node->children, $childPrefix));
            }
        }

        return $result;
    }
}
