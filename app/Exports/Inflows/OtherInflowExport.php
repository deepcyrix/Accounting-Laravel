<?php

namespace App\Exports\Inflows;

use App\Models\Inflows\OtherInflow;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class OtherInflowExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $search;

    public $startDate;

    public $endDate;
    // public string $category;

    public $status;

    public function __construct(
        $organization_id, 
        $search,
        $startDate, 
        $endDate, 
        $status = null,
    )
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    public function view(): View
    {
        $listedStatus = listStatuses('other-inflows', null);
        $others = OtherInflow::query()
            ->where('organization_id', $this->organization_id)
            ->statusSort($this->status, $listedStatus)
            ->search($this->search)
            ->with('items')
            ->latest();
        if ($this->startDate && $this->endDate) {
            $others = $others->whereBetween('expected_date', [$this->startDate, $this->endDate]);
        } 

        $rows = collect();
        $others->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        return view('exports.inflows.other-inflows', compact('rows'));
    }

    public function columnFormats(): array
    {
        return [
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Total Expected Amount Column e.g 12,000.00
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Total Expected Amount Column e.g 12,000.00
        ];
    }
}
