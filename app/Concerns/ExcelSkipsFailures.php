<?php

namespace App\Concerns;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Validators\Failure;

trait ExcelSkipsFailures
{
    protected $failures = [];

    public function onFailure(Failure ...$failures)
    {
        $this->failures = array_merge($this->failures, $failures);
    }

    public function failures(): Collection
    {
        return new Collection($this->failures);
    }

    public function getOnlyValues(): Collection
    {
        return $this->failures()->map(function (Failure $failure) {
            return [
                'row' => $failure->row(),
                'values' => $failure->values(),
            ];
        });
    }

    public function getOnlyErrors(): Collection
    {
        return $this->failures()->map(function (Failure $failure) {
            return [
                'row' => $failure->row(),
                'error' => $failure->errors()[0],
            ];
        });
    }

    public function getParsedFailures(): Collection
    {
        $errors = $this->getOnlyErrors();

        return $this->getOnlyValues()->mapWithKeys(function ($arr) use ($errors) {
            return [$arr['row'] => [
                'row' => $arr['row'],
                'values' => $arr['values'],
                'errors' => $errors->where('row', $arr['row'])->pluck('error')->toArray(),
            ]];
        })->values();
    }
}
