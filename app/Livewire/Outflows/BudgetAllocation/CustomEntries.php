<?php

namespace App\Livewire\Outflows\BudgetAllocation;

use App\Models\Outflows\BudgetAllocationPeriod;
use Livewire\Component;

class CustomEntries extends Component
{
    public array $blocks = [];

    public $total = 0;

    public function mount($budget_allocation_period_id = null)
    {
        if ($entries = old('entries')) {
            $decoded = json_decode($entries, true);

            if (is_array($decoded) && ! empty($decoded)) {
                $this->blocks = $decoded;
                $this->calculateTotals();

                return;
            }
        }

        if ($budget_allocation_period_id) {
            $this->loadData($budget_allocation_period_id);

            return;
        }

        $this->addBlock();
    }

        public function loadData($budget_allocation_period_id)
    {
        $period = BudgetAllocationPeriod::with([
            'budgetAllocations',
            'budgetAllocations.allocationItems',
        ])->findOrFail($budget_allocation_period_id);

        $this->blocks = $period->budgetAllocations
            ->sortBy('approx_date')
            ->values()
            ->map(function ($entry) {
                return [
                    'id' => $entry->id,
                    'date' => $this->normalizeDate($entry->approx_date),
                    'items' => $entry->allocationItems->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'budget_item' => $item->allocation_item,
                            'budget_amt' => number_format((float) $item->approx_amt, 2, '.', ''),
                        ];
                    })->toArray(),
                ];
            })
            ->toArray();

        if (empty($this->blocks)) {
            $this->addBlock();

            return;
        }

        $this->calculateTotals();
    }

    private function normalizeDate($value): string
    {
        if (empty($value)) {
            return '';
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        $timestamp = strtotime((string) $value);

        return $timestamp ? date('Y-m-d', $timestamp) : '';
    }

    public function addBlock()
    {
        $this->blocks[] = [
            'id' => null,
            'date' => '',
            'items' => [
                ['id' => null, 'budget_item' => '', 'budget_amt' => null],
            ],
        ];

        $this->calculateTotals();
    }

    public function removeBlock($index)
    {
        unset($this->blocks[$index]);
        $this->blocks = array_values($this->blocks);
        $this->calculateTotals();
    }

    public function addItem($blockIndex)
    {
        $this->blocks[$blockIndex]['items'][] = [
            'id' => null,
            'budget_item' => '',
            'budget_amt' => null,
        ];

        $this->calculateTotals();
    }

    public function removeItem($blockIndex, $itemIndex)
    {
        unset($this->blocks[$blockIndex]['items'][$itemIndex]);
        $this->blocks[$blockIndex]['items'] = array_values($this->blocks[$blockIndex]['items']);
        $this->calculateTotals();
    }

    public function updatedBlocks()
    {
        $this->calculateTotals();
    }

    public function blockTotal($blockIndex): float
    {
        $total = 0;

        foreach ($this->blocks[$blockIndex]['items'] ?? [] as $item) {
            $total += floatval(str_replace(',', '', $item['budget_amt'] ?? 0));
        }

        return $total;
    }

    public function calculateTotals()
    {
        $total = 0;

        foreach (array_keys($this->blocks) as $index) {
            $total += $this->blockTotal($index);
        }

        $this->total = $total;
    }

    public function render()
    {
        return view('livewire.outflows.budget-allocation.custom-entries');
    }
}
