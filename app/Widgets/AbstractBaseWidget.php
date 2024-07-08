<?php

namespace App\Widgets;

use Arrilot\Widgets\AbstractWidget as ArrilotAbstractWidget;
use Exception;

abstract class AbstractBaseWidget extends ArrilotAbstractWidget
{
    private array $layouts = [];

    private string $defaulCurrencySymbol = '₱';

    protected function setLayout(array $layouts): void
    {
        $this->validateArrayStructure($layouts);

        $this->layouts = $layouts;
    }

    protected function getLayout(): array
    {
        return $this->layouts;
    }

    protected function appendLayout(
        string $icon,
        string $iconbg,
        string $header,
        string $content,
        string $subheader
    ): void {
        $this->layouts[] = compact('icon', 'iconbg', 'header', 'content', 'subheader');
    }

    private function validateArrayStructure(array $layouts)
    {
        $expectedKeys = ['icon', 'iconbg', 'header', 'content', 'subheader'];
        $missingKeys = [];

        foreach ($layouts as $item) {
            $missing = array_diff($expectedKeys, array_keys($item));

            if (! empty($missing)) {
                $missingKeys[] = implode(', ', $missing);
            }
        }

        if (! empty($missingKeys)) {
            $keys = implode(', ', array_unique($missingKeys));
            throw new Exception("Invalid array format, missing keys: {$keys}");
        }
    }

    protected function getCurrencySymbol()
    {
        return auser()?->organization?->currency?->symbol ?? $this->defaulCurrencySymbol;
    }

    protected function formatNumber($value)
    {
        $currencySymbol = $this->getCurrencySymbol();
        $formattedValue = numWidget($value);

        return "{$currencySymbol} {$formattedValue}";
    }
}
