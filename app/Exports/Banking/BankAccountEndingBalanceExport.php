<?php
// AI-CONTEXT-NOTE:{"R":"Excel export for the Banking > Bank Accounts 'Ending Balance Per Month' tab: one row per bank account, 12 columns of end-of-month balances for the selected year.","IDD":[{"?":"Values come from BankAccount::getPreviousBalanceAttribute($month) — the same accessor the web table uses, guaranteeing web/Excel parity"},{"?":"Uses where(organization_id) not organizationWide() because this runs in a queue worker without an authenticated user"}],"A":[{"!!!":"app/Http/Controllers/Banking/BankAccountController.php","CRITICAL":"export() instantiates this when tab=endingBalancePerMonth; constructor arg order must stay in sync"},{"!":"resources/views/exports/banking/bank-accounts-ending-balance.blade.php","How it's affected":"consumes rows + endOfMonthDates from view()"},{"?":"resources/views/banking/accounts/table-ending-balance.blade.php","How it's affected":"web table this export must mirror"}],"AB":[{"?":"BankTransaction balance / balance_converted_to_php data","What changes to it impact this file":"drives every exported cell via getPreviousBalanceAttribute"},{"?":"search/status request params","What changes to it impact this file":"filter which accounts are included"}],"E":[{"!!!":"Export from the Ending Balance Per Month tab with a selected year — Excel must show month columns matching the web table cells exactly","!!":"Export from All Bank Accounts tab still produces the old bank-accounts layout"},{"*":"php -l after edits; accounts with no transactions fall back to opening balance"}]}

namespace App\Exports\Banking;

use App\Models\Banking\BankAccount;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class BankAccountEndingBalanceExport implements FromView, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    public $organization_id;

    public $year;

    public $search;

    public function __construct($organization_id, $year = null, $search = '')
    {
        $this->organization_id = $organization_id;
        $this->year = $year ?? Carbon::now()->year;
        $this->search = $search;
    }

    public function view(): View
    {
        $accounts = BankAccount::query()
            ->where('organization_id', $this->organization_id)
            ->search($this->search)
            ->latest()
            ->get();

        $endOfMonthDates = [];
        for ($month = 1; $month <= 12; $month++) {
            $endOfMonthDates[] = Carbon::createFromDate($this->year, $month, 1)->endOfMonth()->format('Y-m-d');
        }

        return view('exports.banking.bank-accounts-ending-balance', [
            'rows' => $accounts,
            'endOfMonthDates' => $endOfMonthDates,
        ]);
    }

    public function columnFormats(): array
    {
        $formats = [];
        foreach (range('B', 'M') as $column) {
            $formats[$column] = NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1; // Balance columns e.g 12,000.00
        }

        return $formats;
    }
}
