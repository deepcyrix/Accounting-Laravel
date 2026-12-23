<?php

namespace App\Support;

class ChartAccountType
{
    private const OPTIONS_BY_CATEGORY = [
        'asset' => ['Current Asset', 'Non-Current Asset'],
        'liability' => ['Current Liability', 'Non Current Liability'],
        'equity' => ['Equity'],
        'revenue' => ['Other Income', 'Revenue', 'Sales'],
        'expense' => ['Direct Cost', 'Expense', 'Overhead', 'Depreciation', 'Other Expense'],
    ];

    public static function optionsByCategory(): array
    {
        return self::OPTIONS_BY_CATEGORY;
    }

    public static function allOptions(): array
    {
        return collect(self::OPTIONS_BY_CATEGORY)
            ->flatten()
            ->unique()
            ->values()
            ->all();
    }

    public static function categoryForRootName(?string $rootName): ?string
    {
        return match (strtolower(trim((string) $rootName))) {
            'asset', 'assets' => 'asset',
            'liability', 'liabilities' => 'liability',
            'equity', 'equities' => 'equity',
            'sales', 'revenue' => 'revenue',
            'expense', 'expenses' => 'expense',
            default => null,
        };
    }

    public static function allows(?string $type, ?string $rootName): bool
    {
        $category = self::categoryForRootName($rootName);

        return $type === null
            || ($category !== null && in_array($type, self::OPTIONS_BY_CATEGORY[$category], true));
    }
}
