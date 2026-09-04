<?php

namespace App\Exports\Reports\CwtSummary\CustomerTab;

use App\Models\Customer;
use App\Services\Reports\CwtSummaryReport\CustomerService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CustomerTabExport implements FromView, ShouldAutoSize, WithColumnFormatting,WithTitle
{

    public $organization_id;

    public $category;

    public $startDate;

    public $endDate;

    public $sort;

    public $direction;


    public function __construct($organization_id, $category, $startDate, $endDate, $sort = 'defaultSort', $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->category = $category;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return 'Customer CWT 2307 Summary';
    }

    public function view(): View
    {
        $category = $this->category ?? '';
        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));

        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
        $query = Customer::where('organization_id', $this->organization_id)
            ->with([
                // 'projects',
                'invoices' => function($query) use($category, $timeStampStart, $timeStampEnd) {
                    $query->when($category, function($query, $category){
                        return $query->where('category', $category);
                    });
                    $query->whereHas('statusFlags', function ($q) {
                        $q->whereIn('name', ['Sent to client', 'Partially collected','Fully collected','Tax certificate on-hand'])
                            ->where('id', function ($q) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                            });
                    });
                    $query->where('tax_code_id', '!=', null);
                    $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
                }
            ])
            ->whereHas('invoices', function($query) use($timeStampStart, $timeStampEnd){
                $query->where('organization_id', $this->organization_id);
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected','Fully collected','Tax certificate on-hand'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                });
                $query->where('tax_code_id', '!=', null);
                $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
            })
            ->withSum([
                'invoices as total_tax_cert_receivable' => function ($query) use($timeStampStart,$timeStampEnd) {
                    $query->whereNotNull('tax_code_id');
                    $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
                    $query->whereDoesntHave('statusFlags', function ($statusQuery) use ($timeStampEnd) {
                        $statusQuery->where('created_at', '<=', $timeStampEnd)
                                    ->where('name', 'Tax certificate on-hand');
                    });
                }
            ], 'ewt')
            ->withSum([
                'invoices as total_tax_cert_on_hand' => function ($query) use($timeStampStart,$timeStampEnd) {
                    // $query->whereNotNull('tax_code_id')
                    //     ->whereHas('statusFlags', function ($statusQuery) use($timeStampStart,$timeStampEnd) {
                    //         $statusQuery->whereBetween('created_at', [$timeStampStart, $timeStampEnd])
                    //             ->where('name', 'Tax certificate on-hand');
                    //     });
                    $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
                    $query->whereHas('statusFlags', function ($q) use ($timeStampStart, $timeStampEnd) {
                        $q->where('created_at', '<=', $timeStampEnd);
                        $q->whereIn('name', ['Tax certificate on-hand'])
                            ->where('id', function ($q) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                            });
                    });
                }
            ], 'ewt');

        $customerService = new CustomerService();
        $allCustomers = $query->get();
        $customers = $customerService->sortAndPaginate($query, false, $this->sort, $this->direction);

        $totalTaxCertReceivable = $customers->pluck('total_tax_cert_receivable', 'code');
        $totalTaxCertOnHand = $customers->pluck('total_tax_cert_on_hand', 'code');

        
        return view('exports.reports.cwt-summary.customer-tab.customer-tab', [
            'customers' => $customers,
            'allCustomers' => $allCustomers,
            'totalTaxCertReceivable' => $totalTaxCertReceivable,
            'totalTaxCertOnHand' => $totalTaxCertOnHand,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 // Column e.g 12,000
        ];
    }
}
