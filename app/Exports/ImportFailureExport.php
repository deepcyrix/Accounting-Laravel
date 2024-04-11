<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Validators\Failure;

class ImportFailureExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    use Exportable;

    public Collection $failures;


    public function __construct(Collection $failures)
    {
        $this->failures = $failures
            ->map(
                fn($array) => array_merge(
                    $array['values'],
                    ['errors' => implode(' ', $array['errors'])],
                    ['row #' => $array['row']]
                )
            );
    }

    public function headings(): array
    {
        return array_keys($this->failures->first());
    }

    public function collection()
    {
        return $this->failures;
    }
}