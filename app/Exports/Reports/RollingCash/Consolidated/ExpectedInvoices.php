<?php

namespace App\Exports\Reports\RollingCash\Consolidated;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ExpectedInvoices implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $reportDate;

    public $period;

    public function __construct($organization_id, $reportDate, $period)
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
    }

    public function title(): string
    {
        return "Schedule 1: Expected Invoice Collections";
    }

    public function view() : View
    {
        $titleRange = getTitleRangeRolling($this->reportDate, $this->period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];

        $invoices = Invoice::where('organization_id', $this->organization_id)
            ->with([
                'customer',
                'project',
                'invoiceItems' => function ($query) {
                    $query->limit(1);
                }
            ])
            ->where('due_date', '<=', end($rangeFromNow))
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Sent to client', 'Partially collected'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                    });
            })
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected')
                        ->whereNotNull('tax_code_id');
                })
                ->orWhereDoesntHave('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected');
                });
            })
            ->orderBy('due_date')
            // ->paginate(50, ['*'], 'invoices')
            ->get()
            ;

        return view('exports.reports.rolling-cash.consolidated.expected-invoices',[
            'invoices' => $invoices,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 // Column e.g 12,0000
        ];
    }
}
