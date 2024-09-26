<?php

namespace App\Exports\Inflows;

use App\Models\Inflows\SalesOrder;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class OrderExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $startDate;

    public $endDate;

    public string $category;

    public $status;

    public function __construct(
        $organization_id, 
        $startDate, 
        $endDate, 
        $category,
        $status = null,
    )
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->category = $category;
        $this->status = $status;
    }

    public function view(): View
    {
        if ($this->category == 'sales'){
            $module = 'sales-orders';
        }
        else{
            $module = 'job-orders';
        }

        $listedStatus = listModuleStatuses($module);
        $orders = SalesOrder::query()
            ->where('organization_id', $this->organization_id)
            ->with('salesOrderItems')
            ->statusSort($this->status, $listedStatus)
            ->where('category', $this->category);
        if ($this->startDate && $this->endDate) {
            $orders = $orders->whereBetween('date', [$this->startDate, $this->endDate]);
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
            $orders = $orders->whereBetween('date', [$startdate, $enddate]);
        }
        $rows = collect();
        $orders->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        return view('exports.inflows.orders', compact('rows'));
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }
}
