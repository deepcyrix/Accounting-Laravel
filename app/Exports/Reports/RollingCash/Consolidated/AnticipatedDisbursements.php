<?php

namespace App\Exports\Reports\RollingCash\Consolidated;


use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\BudgetAllocation;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AnticipatedDisbursements implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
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
        return "Schedule 3: Anticipated Disbursements";
    }

    public function view() : View
    {
        $titleRange = $this->getTitleRange($this->reportDate, $this->period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];

        $paymentRequests = PaymentRequest::where('organization_id', $this->organization_id)
            ->with([
                'project',
                'payee'
            ])
            ->where('req_payment_date', '<=', end($rangeFromNow))
            ->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Approved','Uploaded PDF'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'payment_requests.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                    });
            })
            ->orderBy('req_payment_date')
            // ->paginate(50, ['*'], 'paymentRequests')
            ->get();

        return view('exports.reports.rolling-cash.consolidated.anticipated-disbursements',[
            'paymentRequests' => $paymentRequests,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 // Column e.g 12,0000
        ];
    }

    public function getTitleRange($date, $type)
    {
        switch ($type) {
            case 'weekly':
                $rangeBefore = weeksBefore(5, $date);
                $rangeFromNow = weeksFromNow(5, $date);
                $title = 'Weekly Rolling Cash Flow Forecast';
                break;
            case 'monthly':
                $rangeBefore = monthsBefore(5, $date);
                $rangeFromNow = monthsFromNow(5, $date);
                $title = 'Monthly Rolling Cash Flow Forecast';
                break;
            case 'quarterly':
                $rangeBefore = quartersBefore(4, $date);
                $rangeFromNow = quartersFromNow(5, $date);
                $title = 'Quarterly Rolling Cash Flow Forecast';
                break;
            case 'annually':
                $rangeBefore = yearsBefore(4, $date);
                $rangeFromNow = yearsFromNow(5, $date);
                $title = 'Yearly Rolling Cash Flow Forecast';
                break;
            default:
                $rangeBefore = daysBefore(5, $date);
                $rangeFromNow = daysFromNow(5, $date);
                $title = 'Daily Rolling Cash Flow Forecast';
                break;
        }

        return $titleRange = [
            'rangeBefore' => $rangeBefore,
            'rangeFromNow' => $rangeFromNow,
            'title' => $title,
        ];
    }
}
