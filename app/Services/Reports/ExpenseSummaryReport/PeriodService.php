<?php

namespace App\Services\Reports\ExpenseSummaryReport;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class PeriodService
{
    protected int $startYear;
    protected int $range;
    protected int $startMonth;
    protected int $endMonth;

    public function __construct(
        int $startYear = null,
        int $range = 5,
        int $startMonth = 1,
        int $endMonth = 12
    ) {
        $this->startYear = $startYear ?? now()->year;
        $this->range = $range;
        $this->startMonth = $startMonth;
        $this->endMonth = $endMonth;
    }

    public function getYears(): Collection
    {
        return collect(range($this->startYear, $this->startYear + $this->range - 1));
    }

    public function getMonths(): Collection
    {
        $months = collect();
        $current = Carbon::create(null, $this->startMonth, 1);

        do {
            $months->push($current->format('F'));
            $current->addMonth();
        } while ((int)$current->format('n') !== (($this->endMonth % 12) + 1));

        return $months;
    }

    public function getPeriodData(): array
    {
        return [
            'years' => $this->getYears(),
            'months' => $this->getMonths(),
        ];
    }

    public function getDateRange(): array
    {
        $startDate = Carbon::create($this->startYear, $this->startMonth, 1)->startOfMonth();
        $endDate = Carbon::create($this->startYear + $this->range - 1, $this->endMonth, 1)->endOfMonth();
        return [$startDate, $endDate];
    }
}
