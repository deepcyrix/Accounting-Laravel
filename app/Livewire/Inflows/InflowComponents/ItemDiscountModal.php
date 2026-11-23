<?php

namespace App\Livewire\Inflows\InflowComponents;

use Livewire\Attributes\On;
use Livewire\Component;

class ItemDiscountModal extends Component
{
    private const MAX_DISCOUNTS = 5;

    public int $itemIndex;
    public array $discounts = [[
        'discount_name' => 'regular_discount',
        'discount_type' => 'amount',
        'discount_amount' => null,
        'discount_value' => null,
    ]];
    public float $subtotal = 0;
    public ?string $discountError = null;

    public $totalDiscount = 0;

    public function mount(int $itemIndex, array $discounts = [], $subtotal)
    {
        $this->itemIndex = $itemIndex;
        $this->discounts = $this->normalizeDiscountRows($discounts ?: [$this->newItemTemplate()]);
        $this->subtotal = $subtotal;
        $this->validateDiscounts();
    }

    #[On('subtotal_item')]
    public function setSubtotal($items): void
    {
        $item = $items[$this->itemIndex] ?? null;
        if (! is_array($item)) {
            return;
        }

        $quantity = $this->parseMoney($item['quantity'] ?? 0);
        $unitCost = $this->parseMoney($item['unit_cost'] ?? 0);

        $this->subtotal = 0;
        if ($quantity <= 0 || $unitCost <= 0) {
            $this->subtotal = 0;

            return;
        }
        $this->subtotal = $quantity * $unitCost;
        $this->computeDiscounts();
    }

    protected function newItemTemplate(): array
    {
        return [
            'discount_name' => 'regular_discount',
            'discount_type' => 'amount',
            'discount_amount' => null,
            'discount_value' => null,
        ];
    }

    protected function normalizeDiscountRows(array $discounts): array
    {
        return array_values(array_map(function ($discount) {
            return array_merge($this->newItemTemplate(), $discount);
        }, $discounts));
    }

    public function addDiscount(): void
    {
        if (count($this->discounts) >= self::MAX_DISCOUNTS) {
            return;
        }

        $this->discounts[] = $this->newItemTemplate();
        $this->computeDiscounts();
    }

    public function removeDiscount(int $discountIndex): void
    {
        unset($this->discounts[$discountIndex]);
        $this->discounts = array_values($this->discounts);
        $this->computeDiscounts();
    }

    public function handleDiscountTypeChange(int $discountIndex): void
    {
        if (! isset($this->discounts[$discountIndex])) {
            return;
        }

        if ($this->discounts[$discountIndex]['discount_type'] === 'percent') {
            $this->discounts[$discountIndex]['discount_value'] = $this->normalizePercentValue(
                $this->discounts[$discountIndex]['discount_value']
            );
        }

        $this->computeDiscounts();
    }

    public function updatedDiscounts(): void
    {
        $this->computeDiscounts();
    }

    protected function normalizePercentValue($value): string
    {
        $cleanValue = preg_replace('/[^0-9.]/', '', (string) $value);
        $numeric = $cleanValue === '' ? 0 : floatval($cleanValue);
        $clamped = max(0, min(100, $numeric));

        return (string) round($clamped, 2);
    }

    protected function parseMoney($value): float
    {
        return floatval(str_replace(',', '', (string) $value));
    }

    public function computeDiscounts(): void
    {
        $this->discountError = null;
        $currentPrice = $this->subtotal;
        $totalDiscount = 0;
        $computedDiscounts = [];

        foreach ($this->discounts as $rowIndex => $discount) {
            $type = $discount['discount_type'] ?? 'amount';
            $value = $this->parseMoney($discount['discount_value'] ?? 0);
            $discountAmount = 0;

            if ($type === 'percent') {
                if ($value < 0 || $value > 100) {
                    $this->discountError = 'Discount percentage must be between 0 and 100.';
                    $this->totalDiscount = 0;
                    return;
                }

                $discountAmount = $currentPrice * ($value / 100);
                $currentPrice -= $discountAmount;
            } else {
                if ($value < 0) {
                    $this->discountError = 'Discount amount must be zero or positive.';
                    $this->totalDiscount = 0;
                    return;
                }

                if ($value > $currentPrice) {
                    $this->discountError = 'Discount amount on row ' . ($rowIndex + 1) . ' cannot exceed the remaining subtotal.';
                    $this->totalDiscount = 0;
                    return;
                }

                $discountAmount = $value;
                $currentPrice -= $discountAmount;
            }

            $totalDiscount += $discountAmount;
            $computedDiscounts[$rowIndex] = array_merge($discount, [
                'discount_amount' => round(floatval($discountAmount), 2),
            ]);
        }

        $this->discounts = $computedDiscounts + array_slice($this->discounts, count($computedDiscounts));
        $this->totalDiscount = $totalDiscount;
    }

    public function validateDiscounts(): bool
    {
        $this->computeDiscounts();
        return $this->discountError === null;
    }

    public function saveItemDiscounts(): void
    {
        if (! $this->validateDiscounts()) {
            return;
        }

        foreach ($this->discounts as $index => $item) {
            $this->discounts[$index]['discount_value'] = $this->parseMoney($item['discount_value'] ?? 0);
        }

        $this->dispatch('saveItemDiscounts', $this->itemIndex, $this->discounts);
        $this->dispatch('hide-modal', ['id' => "discount-modal-{$this->itemIndex}"]);
    }

    public function render()
    {
        return view('livewire.inflows.inflow-components.item-discount-modal');
    }
}
