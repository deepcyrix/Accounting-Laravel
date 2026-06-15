<?php

namespace App\Services\Core\JournalEntry;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowPeriod;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use Illuminate\Support\Facades\DB;

/**
 * Service is mainly focused on the Widget.
 * PendingJournalEntryWidget.php
 */
class PendingJournalEntryService
{
    public function summary($start, $end): array
    {
        $rows = [];

        /*
        |--------------------------------------------------------------------------
        | Invoice Categories
        |--------------------------------------------------------------------------
        */

        $rows[] = $this->invoiceSummary('sales', 'Sales Invoice', $start, $end);
        $rows[] = $this->invoiceSummary('service', 'Service Invoice', $start, $end);
        $rows[] = $this->invoiceSummary('progress-billing', 'Progress Billing Invoice', $start, $end);

        /*
        |--------------------------------------------------------------------------
        | Acknowledgement Receipt
        |--------------------------------------------------------------------------
        */
        $rows[] = $this->acknowledgementReceiptSummary($start, $end);
        

        /*
        |--------------------------------------------------------------------------
        | Other Inflow
        |--------------------------------------------------------------------------
        */
        $rows[] = $this->otherInflowSummary($start, $end);

        /*
        |--------------------------------------------------------------------------
        | Payment Request
        |--------------------------------------------------------------------------
        */

        $rows[] = $this->paymentRequestSummary($start, $end);

        /*
        |--------------------------------------------------------------------------
        | Cash Advance
        |--------------------------------------------------------------------------
        */
        $rows[] = $this->cashAdvanceSummary($start, $end);

        /*
        |--------------------------------------------------------------------------
        | Project Cash Advance
        |--------------------------------------------------------------------------
        */
        $rows[] = $this->projectCashAdvanceSummary($start, $end);

        /*
        |--------------------------------------------------------------------------
        | Cash Voucher
        |--------------------------------------------------------------------------
        */
        $rows[] = $this->cashVoucherSummary($start, $end);

        /*
        |--------------------------------------------------------------------------
        | Check Voucher
        |--------------------------------------------------------------------------
        */
        $rows[] = $this->checkVoucherSummary($start, $end);

        /*
        |--------------------------------------------------------------------------
        | Petty Cash Voucher
        |--------------------------------------------------------------------------
        */
        $rows[] = $this->pettyCashVoucherSummary($start, $end);

        /*
        |--------------------------------------------------------------------------
        | Telex Voucher
        |--------------------------------------------------------------------------
        */
        $rows[] = $this->telexVoucherSummary($start, $end);

        /*
        |--------------------------------------------------------------------------
        | Disbursement Voucher
        |--------------------------------------------------------------------------
        */
        $rows[] = $this->disbursementVoucherSummary($start, $end);

        /*
        |--------------------------------------------------------------------------
        | Budget Allocation
        |--------------------------------------------------------------------------
        */
        $rows[] = $this->budgetAllocationSummary($start, $end);

        /*
        |--------------------------------------------------------------------------
        | Totals
        |--------------------------------------------------------------------------
        */

        $totalCount = collect($rows)->sum('count');
        $totalAmount = collect($rows)->sum('amount');

        foreach ($rows as &$row) {
            $row['percent'] = $totalCount > 0
                ? round(($row['count'] / $totalCount) * 100)
                : 0;
        }

        return [
            'rows' => $rows,
            'total_count' => $totalCount,
            'total_amount' => $totalAmount,
        ];
    }

    /**
     * Add here more models query
     * 
     */
    private function invoiceSummary($category, $label, $start, $end): array
    {
        $query = Invoice::organizationWide()
            ->whereBetween('inv_date', [$start, $end])
            ->where('category', $category)
            // ->missingJournalEntry()
            ->missingJournalEntry('total', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount')
            ;

        $pendingAmount = (clone $query)->sum('total') - (clone $query)->sum('je_total');

        return [
            'key' => $category,
            'header' => $label . '',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-file-invoice',
            'iconbg' => 'bg-green-lt',
            'url' => route("portal.{$category}-invoices.index", ['has_journal_entry' => 'without journal entry'])
        ];
    }

    private function acknowledgementReceiptSummary($start, $end): array
    {
        $query = AcknowledgementReceipt::organizationWide()
            ->whereBetween('received_date', [$start, $end])
            ->missingJournalEntry('amount', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount')
            // ->missingJournalEntry()
            ;

        $pendingAmount = (clone $query)->sum('amount') - (clone $query)->sum('je_total');

        return [
            'key' => 'acknowledgement-receipt',
            'header' => 'Acknowledgement Receipt',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-cash',
            'iconbg' => 'bg-green-lt',
            'url' => route("portal.acknowledgement-receipts.index", ['has_journal_entry' => 'without journal entry'])
        ];
    }

    private function otherInflowSummary($start, $end): array
    {
        $query = OtherInflow::organizationWide()
            ->whereBetween('start_date', [$start, $end])
            // ->missingJournalEntry()
            ->missingJournalEntry('total_expected_amt', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount')
            ;

        $pendingAmount = (clone $query)->sum('total_expected_amt') - (clone $query)->sum('je_total');

        return [
            'key' => 'other-inflow',
            'header' => 'Other Inflow',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-cash',
            'iconbg' => 'bg-green-lt',
            'url' => route("portal.other-inflows.index", ['has_journal_entry' => 'without journal entry'])
        ];
    }

    private function paymentRequestSummary($start, $end): array
    {
        $query = PaymentRequest::organizationWide()
            ->whereBetween('request_date', [$start, $end])
            // ->missingJournalEntry()
            ->missingJournalEntry('total_amt', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount')
            ;

        $pendingAmount = (clone $query)->sum('total_amt') - (clone $query)->sum('je_total');

        return [
            'key' => 'payment-request',
            'header' => 'Payment Request',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-cash',
            'iconbg' => 'bg-orange-lt',
            'url' => route('portal.payment-requests.index', ['has_journal_entry' => 'without journal entry'])
        ];
    }

    private function cashAdvanceSummary($start, $end): array
    {
        $query = CashAdvance::organizationWide()
            ->whereBetween('request_date', [$start, $end])
            // ->missingJournalEntry()
            ->missingJournalEntry('budget_amt', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount')
            ;

        $pendingAmount = (clone $query)->sum('budget_amt') - (clone $query)->sum('je_total');

        return [
            'key' => 'cash-advance',
            'header' => 'Cash Advance',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-cash',
            'iconbg' => 'bg-orange-lt',
            'url' => route("portal.cash-advances.index", ['has_journal_entry' => 'without journal entry'])
        ];
    }

    private function projectCashAdvanceSummary($start, $end): array
    {
        $query = ProjectCashAdvance::organizationWide()
            ->whereBetween('request_date', [$start, $end])
            // ->missingJournalEntry()
            ->missingJournalEntry('budget_amt', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount');

        $pendingAmount = (clone $query)->sum('budget_amt') - (clone $query)->sum('je_total');

        return [
            'key' => 'project-cash-advance',
            'header' => 'Project Cash Advance',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-cash',
            'iconbg' => 'bg-orange-lt',
            'url' => route("portal.project-cash-advances.index", ['has_journal_entry' => 'without journal entry'])
        ];
    }

    private function cashVoucherSummary($start, $end): array
    {
        $query = CashVoucher::organizationWide()
            ->whereBetween('date', [$start, $end])
            // ->missingJournalEntry()
            ->missingJournalEntry('total_amt', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount')
            ;
        
        $pendingAmount = (clone $query)->sum('total_amt') - (clone $query)->sum('je_total');

        return [
            'key' => 'cash-voucher',
            'header' => 'Cash Voucher',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-cash',
            'iconbg' => 'bg-orange-lt',
            'url' => route("portal.cash-vouchers.index", ['has_journal_entry' => 'without journal entry'])
        ];
    }

    private function checkVoucherSummary($start, $end): array
    {
        $query = CheckVoucher::organizationWide()
            ->whereBetween('date', [$start, $end])
            // ->missingJournalEntry()
            ->missingJournalEntry('total_amt', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount')
            ;

        $pendingAmount = (clone $query)->sum('total_amt') - (clone $query)->sum('je_total');

        return [
            'key' => 'check-voucher',
            'header' => 'Check Voucher',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-cash',
            'iconbg' => 'bg-orange-lt',
            'url' => route("portal.check-vouchers.index", ['has_journal_entry' => 'without journal entry']),
        ];
    }

    private function pettyCashVoucherSummary($start, $end): array
    {
        $query = PettyCashVoucher::organizationWide()
            ->whereBetween('date', [$start, $end])
            // ->missingJournalEntry()
            ->missingJournalEntry('total_amt', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount')
            ;

        $pendingAmount = (clone $query)->sum('total_amt') - (clone $query)->sum('je_total');

        return [
            'key' => 'petty-cash-voucher',
            'header' => 'Petty Cash Voucher',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-cash',
            'iconbg' => 'bg-orange-lt',
            'url' => route("portal.petty-cash-vouchers.index", ['has_journal_entry' => 'without journal entry'])
        ];
    }

    private function telexVoucherSummary($start, $end): array
    {
        $query = TelexVoucher::organizationWide()
            ->whereBetween('date', [$start, $end])
            // ->missingJournalEntry()
            ->missingJournalEntry('total_amt', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount')
            ;

        $pendingAmount = (clone $query)->sum('total_amt') - (clone $query)->sum('je_total');

        return [
            'key' => 'telex-voucher',
            'header' => 'Telex Voucher',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-cash',
            'iconbg' => 'bg-orange-lt',
            'url' => route("portal.telex-vouchers.index", ['has_journal_entry' => 'without journal entry'])
        ];
    }

    private function disbursementVoucherSummary($start, $end): array
    {
        $query = Voucher::organizationWide()
            ->whereBetween('date', [$start, $end])
            // ->missingJournalEntry()
            ->missingJournalEntry('total_amt', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount')
            ;

        $pendingAmount = (clone $query)->sum('total_amt') - (clone $query)->sum('je_total');

        return [
            'key' => 'disbursement-voucher',
            'header' => 'Disbursement Voucher',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-cash',
            'iconbg' => 'bg-orange-lt',
            'url' => route('portal.vouchers.index', ['has_journal_entry' => 'without journal entry'])
        ];
    }

    private function budgetAllocationSummary($start, $end): array
    {
        $query = BudgetAllocation::organizationWide()
            ->whereBetween('start_date', [$start, $end])
            // ->missingJournalEntry()
            ->missingJournalEntry('total_amt', 'debit_amount')
            ->withSum('journalEntries as je_total', 'debit_amount')
            ;

        $pendingAmount = (clone $query)->sum('total_amt') - (clone $query)->sum('je_total');

        return [
            'key' => 'budget-allocation',
            'header' => 'Budget Allocation',
            'count' => (clone $query)->count(),
            'amount' => $pendingAmount,
            'icon' => 'ti-cash',
            'iconbg' => 'bg-orange-lt',
            'url' => route("portal.budget-allocations.index", ['has_journal_entry' => 'without journal entry'])
        ];
    }
}