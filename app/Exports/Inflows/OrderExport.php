<?php

namespace App\Exports\Inflows;

use App\Helpers\CategoryHelper;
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

    public $search;

    public $startDate;

    public $endDate;

    public string $category;

    public $status;

    public function __construct(
        $organization_id, 
        $search,
        $startDate, 
        $endDate, 
        $category,
        $status = null,
    )
    {
        $this->organization_id = $organization_id;
        $this->search = $search;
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
            ->search($this->search)
            ->statusSort($this->status, $listedStatus)
            ->where('category', $this->category)
            ->latest()
            ;

        if ($this->startDate && $this->endDate) {
            $orders = $orders->whereBetween('date', [$this->startDate, $this->endDate]);
        }

        $rows = collect();
        $orders->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        // Process category hierarchies
        $categoryHelper = new CategoryHelper();
        $parentColumns = $categoryHelper->getParentCategoryColumns($this->organization_id);
        $processedRows = $categoryHelper->mapEntryCategories($rows, $parentColumns);
        $maxCategoryDepth = $categoryHelper->getMaxCategoryDepth($rows);

        return view('exports.inflows.orders', [
            'rows' => $processedRows,
            'parentColumns' => $parentColumns,
            'maxCategoryDepth' => $maxCategoryDepth,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'N' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }
}
