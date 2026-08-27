<?php
// AI-CONTEXT-NOTE:{"R":"Excel export class for the Sales Detail Report rendering exports/reports/sales-details/consolidated via PrepareDataService, honoring search/select_invoices/date range/customer/project filters.","IDD":[{"?":"customer and project arrive as PLAIN codes (same as web lookup) — never decrypt() them; decrypting non-encrypted strings throws DecryptException and fails the queued job"},{"?":"Runs in a queue worker — must not read request(); all filters injected via constructor"}],"A":[{"!!!":"app/Http/Controllers/Reports/SalesDetailController.php","CRITICAL":"export() builds this class with named args; constructor signature changes break the export"},{"!":"resources/views/exports/reports/sales-details/consolidated.blade.php","How it's affected":"consumes totals array from calculateIndexData"},{"?":"app/Services/Reports/SalesDetailReport/PrepareDataService.php","How it's affected":"does all querying; keep its params in sync"}],"AB":[{"?":"Livewire filter components param names (search/select_invoices/period_range/customer_code/project_code)","What changes to it impact this file":"controller passes them straight through"},{"?":"Invoice scopes used by PrepareDataService","What changes to it impact this file":"alter exported rows/totals"}],"E":[{"!!!":"Export Excel WITH customer and/or project filter applied — must succeed and match the filtered web table (regression: decrypt() crashed the job)"},{"!!":"Export without filters still works (fallback dates -5 years..now)"},{"*":"php -l after edits"}]}

namespace App\Exports\Reports\SalesDetail;

use App\Models\Core\Category;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Project;
use App\Services\Reports\SalesDetailReport\PrepareDataService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class Consolidated implements FromView, ShouldAutoSize, WithColumnFormatting,WithTitle
{
    public $organization_id;

    public $category;

    public $startDate;

    public $endDate;

    public $search;

    public $categories;

    public $customer;

    public $project;

    public $sort;

    public $direction;

    public function __construct($organization_id,
        $category, 
        $startDate, 
        $endDate, 
        $search, 
        // $categories, 
        $customer = null,
        $project = null,
        $sort = 'inv_date',
        $direction = 'asc'
    )
    {
        $this->organization_id = $organization_id;
        $this->category = $category;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->search = $search;
        // $this->categories = $categories;
        $this->customer = $customer;
        $this->project = $project;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Sales Detail Report";
    }

    public function view(): View
    {
        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-5 years'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));

        $search = $this->search;
        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();

        $customer = null;
        if ($this->customer) {
            $customer = Customer::where('code', $this->customer)->firstOrFail();
        }

        $project = null;
        if ($this->project) {
            $project = Project::where('code', $this->project)->firstOrFail();
        }

        $prepareDataService = new PrepareDataService();
        $totals = $prepareDataService->calculateIndexData(
            organization_id: $this->organization_id,
            search: $search,
            startDate: $timeStampStart,
            endDate: $timeStampEnd,
            category: $this->category,
            customer: $customer,
            project: $project,
            isPaginated: false,
            sort: $this->sort,
            direction: $this->direction,
        );

        return view('exports.reports.sales-details.consolidated', array_merge([

        ], $totals));
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }
}
