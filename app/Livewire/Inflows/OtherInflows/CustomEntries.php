<?php

namespace App\Livewire\Inflows\OtherInflows;

use App\Models\Inflows\OtherInflowPeriod;
use Livewire\Component;

class CustomEntries extends Component
{
    public array $blocks = [];

    public $total = 0;

    public function mount($other_inflow_period_id = null)
    {
        if ($entries = old('entries')) {
            $decoded = json_decode($entries, true);

            if (is_array($decoded) && ! empty($decoded)) {
                $this->blocks = $decoded;
                $this->calculateTotals();

                return;
            }
        }

        if ($other_inflow_period_id) {
            $this->loadData($other_inflow_period_id);

            return;
        }

        $this->addBlock();
    }

    public function loadData($other_inflow_period_id)
    {
        $period = OtherInflowPeriod::with([
            'otherInflows',
            'otherInflows.items',
        ])->findOrFail($other_inflow_period_id);

        $this->blocks = $period->otherInflows
            ->sortBy('expected_date')
            ->values()
            ->map(function ($entry) {
                return [
                    'id' => $entry->id,
                    'date' => $this->normalizeDate($entry->expected_date),
                    'items' => $entry->items->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'inflow_item' => $item->inflow_item,
                            'expected_amt' => number_format((float) $item->expected_amt, 2, '.', ''),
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

    /**
     * Whatever the model hands back — Carbon, string, null — return a
     * Y-m-d string the browser's <input type="date"> will accept, or ''.
     */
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
                ['id' => null, 'inflow_item' => '', 'expected_amt' => null],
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
            'inflow_item' => '',
            'expected_amt' => null,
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
            $total += floatval(str_replace(',', '', $item['expected_amt'] ?? 0));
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
        return view('livewire.inflows.other-inflows.custom-entries');
    }
}
