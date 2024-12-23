<?php

namespace App\Exports\Reports\RollingCash\Consolidated;

use App\Models\Banking\BankAccount;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CashPosition implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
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
        return "Cash Position Report";
    }


    public function view(): View
    {
        $titleRange = $this->getTitleRange($this->reportDate, $this->period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];

        $bankAccounts = BankAccount::where('organization_id', $this->organization_id)
            ->with('transactions')
            ->whereHas('transactions', function($query) {
                $query->where('recon_status', 'reconciled');
            })
            ->get();


        return view('exports.reports.rolling-cash.consolidated.cash-position',[
            'titleRange' => $titleRange,
            'rangeBefore' => $rangeBefore,
            'rangeFromNow' => $rangeFromNow,
            'bankAccounts' => $bankAccounts,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Column e.g 12,000.00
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
