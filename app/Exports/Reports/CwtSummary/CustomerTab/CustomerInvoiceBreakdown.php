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

class CustomerInvoiceBreakdown implements FromView, ShouldAutoSize, WithColumnFormatting,WithTitle
{

    public $customer_id;
    public $organization_id;

    public $category;

    public $startDate;

    public $endDate;


    public function __construct($customer_id, $organization_id, $category, $startDate, $endDate)
    {
        $this->customer_id = $customer_id;
        $this->organization_id = $organization_id;
        $this->category = $category;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function title(): string
    {
        $customer = Customer::find($this->customer_id);
        return "{$customer->entry} Invoice Breakdown";
    }

    public function view(): View
    {
        $timeStampStart = Carbon::parse($this->startDate ?? '-6 days')->startOfDay();
        $timeStampEnd = Carbon::parse($this->endDate ?? 'now')->endOfDay();

        $customer = Customer::where('id', $this->customer_id)
            ->with(['invoices' => function ($query) use ($timeStampStart, $timeStampEnd) {
                $query->where('organization_id', $this->organization_id);
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected','Fully collected', 'Tax certificate on-hand'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                });
                $query->whereNotNull('tax_code_id');
                $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
                $query->withCount(['statusFlags as total_fully_collected' => function ($q) use ($timeStampEnd) {
                    $q->whereNotExists(function ($statusQuery) use ($timeStampEnd) {
                        $statusQuery->select('id')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice')
                            ->where('created_at', '<=', $timeStampEnd)
                            ->where('name', 'Tax certificate on-hand')
                            ->where('id', function ($q) use ($timeStampEnd) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice')
                                    ->where('created_at', '<=', $timeStampEnd);
                            });
                    });
                }]);
                $query->withCount(['statusFlags as total_tax_cert_on_hand' => function ($q) use($timeStampEnd) {
                    $q->where('created_at', '<=', $timeStampEnd);
                    $q->whereIn('name', ['Tax certificate on-hand'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                }], 'id');
            }])
            ->withSum([
                'invoices as total_tax_cert_receivable' => function ($query) use($timeStampStart,$timeStampEnd) {
                    $query->whereNotNull('tax_code_id')
                        ->whereDoesntHave('statusFlags', function ($statusQuery) use($timeStampStart,$timeStampEnd) {
                            $statusQuery->whereBetween('created_at', [$timeStampStart, $timeStampEnd])
                                ->where('name', 'Tax certificate on-hand');
                        });
                }
            ], 'ewt')
            ->withSum([
                'invoices as total_tax_cert_on_hand' => function ($query) use($timeStampStart,$timeStampEnd) {
                    $query->whereNotNull('tax_code_id')
                        ->whereHas('statusFlags', function ($statusQuery) use($timeStampStart,$timeStampEnd) {
                            $statusQuery->whereBetween('created_at', [$timeStampStart, $timeStampEnd])
                                ->where('name', 'Tax certificate on-hand');
                        });
                }
            ], 'ewt')
            ->first();

        $invoices = $customer?->invoices;

        return view('exports.reports.cwt-summary.customer-tab.customer-invoice-breakdown',[
            'invoices' => $invoices,
            'customer' => $customer,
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
