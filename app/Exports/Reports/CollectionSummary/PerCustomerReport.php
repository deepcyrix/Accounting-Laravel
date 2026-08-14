<?php

namespace App\Exports\Reports\CollectionSummary;

use App\Models\Core\Category;
use App\Models\Customer;
use App\Services\Reports\CollectionSummary\QueryService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PerCustomerReport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $startDate;

    public $endDate;

    public $period;

    public $dateRanges;

    public $customer_code;

    public $categories;

    public $sort;

    public $direction;

    public function __construct($organization_id, $startDate, $endDate, $period, $customer_code, $categories, $sort = 'collection_date', $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->period = $period;
        $this->customer_code = $customer_code;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Collection Summary Per Customer Report";
    }

    public function view(): View
    {
        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));
        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $customer_code = $this->customer_code ?? '';
        $customers = Customer::select([
                'id',
                'code',
                'organization_id',
                'first_name',
                'last_name',
                'company_name'
            ])
            ->where('organization_id', $this->organization_id)
            ->when($customer_code, function($query) use ($customer_code){
                $query->where('code', $customer_code);
            })
            ->whereHas('invoices', function($query) use ($timeStampStart, $timeStampEnd){
                $query->whereHas('histories', function($sub_query) use($timeStampStart, $timeStampEnd) {
                    $sub_query->whereBetween('date', [$timeStampStart, $timeStampEnd]);
                });
            })
            ->get()
            ->sortBy('entry');

        $prepareQuery = new QueryService();
        $allInvoices = collect();

        foreach ($customers as $customer) {
            $summaryData = $prepareQuery->preparePerCustomerData(
                organization_id: $this->organization_id,
                customer: $customer,
                isPaginated: false,
                startDate: $startDate,
                endDate: $endDate,
                allCategoryIds: $allCategoryIds
            );

            // Iterate through each invoice's collection history
            foreach ($summaryData['invoices'] as $invoiceData) {
                $allInvoices->push([
                    'invoice' => $invoiceData['invoice'],
                    'collection' => $invoiceData['collection'],
                    'collection_amount' => $invoiceData['collection_amount'],
                    'collection_date' => $invoiceData['collection_date'],
                    'customer' => $customer->entry
                ]);
            }
        }

        $allInvoices = (new \App\Services\Reports\CollectionSummary\InvoiceRowSorter())->sort($allInvoices, $this->sort, $this->direction);

        return view('exports.reports.collection-summary.per-customer', [
            'invoices' => $allInvoices,
            'allInvoices' => $allInvoices,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }
}
