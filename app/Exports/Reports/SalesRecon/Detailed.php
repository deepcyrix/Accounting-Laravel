<?php

namespace App\Exports\Reports\SalesRecon;

use App\Models\Core\Category;
use App\Models\Customer;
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

class Detailed implements FromView, ShouldAutoSize, WithColumnFormatting,WithTitle
{

    public $organization_id;

    public $category;

    public $startDate;

    public $endDate;

    public $search;

    public $categories;

    public $customer;

    public function __construct($organization_id, $category, $startDate, $endDate, $search, $categories, $customer = null)
    {
        $this->organization_id = $organization_id;
        $this->category = $category;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->search = $search;
        $this->categories = $categories;
        $this->customer = $customer;
    }

    public function title(): string
    {
        return "Sales Recon Report";
    }

    public function view(): View
    {
        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-5 years'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));

        $customer = null;
        if (request()->customer_code) {
            $customer = Customer::where('code', decrypt(request()->customer_code))->firstOrFail();
        }

        $category = $this->category;
        $encryptedIds = $this->categories;

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();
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
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->when(!empty($customer), function ($query) use ($customer){
                $query->whereHas('customer', function ($q) use($customer){
                    $q->where('customers.id', $customer->id);
                });
            })
            ->withSum(['debitNotes as total_decrease' => function($query) use($timeStampEnd){
                $query->where('amount_type', 'decrease');
                $query->where('date', '<=', $timeStampEnd);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->withSum(['debitNotes as total_increase' => function($query) use($timeStampEnd){
                $query->where('amount_type', 'increase');
                $query->where('date', '<=', $timeStampEnd);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->sortable();

        $queryGet = $query
            ->get()
            ->map(function ($invoice) {
                //Adjusted based on Debit Notes
                $invoice->adjusted_total = $invoice->subtotal + $invoice->total_increase - $invoice->total_decrease;
                $invoice->debit_compute = $invoice->total_increase - $invoice->total_decrease;
                return $invoice;
            });

        $totalVat = $queryGet->sum('vat');
        $totalVatSales = $queryGet->sum('vatable');
        $totalVatZeroRated = $queryGet->sum('vatz');
        $totalVatExempt = $queryGet->sum('vatx');
        $totalNonVat = $queryGet->sum('total_non_vat');

        $totalInvoiceExVat = $queryGet->sum('subtotal') - floatVal($totalVat);
        $totalDebitNote = $queryGet->sum('debit_compute');
        $totalCwt = $queryGet->sum('ewt');
        $totalBalance = $queryGet->sum('balance');
        $totalPaid = $queryGet->sum('ptd');
        $grandTotal = $queryGet->sum('adjusted_total');

        $invoices = $queryGet;

        return view('exports.reports.sales-recon.detailed', [
            'invoices' => $invoices,
            'totalVat' => $totalVat,
            'totalVatSales' => $totalVatSales,
            'totalVatZeroRated' => $totalVatZeroRated,
            'totalVatExempt' => $totalVatExempt,
            'totalNonVat' => $totalNonVat,
            'totalInvoiceExVat' => $totalInvoiceExVat,
            'totalCwt' => $totalCwt,
            'totalBalance' => $totalBalance,
            'totalDebitNote' => $totalDebitNote,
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
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'N' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'O' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'P' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'Q' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
        ];
    }

}
