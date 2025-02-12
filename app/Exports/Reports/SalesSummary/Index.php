<?php

namespace App\Exports\Reports\SalesSummary;

use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class Index implements FromView, ShouldAutoSize, WithColumnFormatting,WithTitle
{

    public $organization_id;

    public $category;

    public $startDate;

    public $endDate;

    public $search;

    public function __construct($organization_id, $category, $startDate, $endDate, $search)
    {
        $this->organization_id = $organization_id;
        $this->category = $category;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->search = $search;
    }

    public function title(): string
    {
        return "Sales Summary Report";
    }

    public function view(): View
    {
        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-5 years'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));
        $category = $this->category;
        $search = $this->search;

        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
        $query = Invoice::where('organization_id', $this->organization_id)
            ->search($search)
            ->with('customer')
            ->whereBetween('inv_date', [$timeStampStart, $timeStampEnd])
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->sortable();

        $totalVat = $query->sum('vat');
        $totalInvoiceExVat = $query->sum('subtotal') - $totalVat;
        $totalCwt = $query->sum('ewt');
        $totalBalance = $query->sum('balance');
        $totalPaid = $query->sum('ptd');
        $grandTotal = $query->sum('total');

        $invoices = $query->get();

        return view('exports.reports.sales-summary.index', [
            'invoices' => $invoices,
            'totalVat' => $totalVat,
            'totalInvoiceExVat' => $totalInvoiceExVat,
            'totalCwt' => $totalCwt,
            'totalBalance' => $totalBalance,
            'totalPaid' => $totalPaid,
            'grandTotal' => $grandTotal
        ]);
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
        ];
    }

}
