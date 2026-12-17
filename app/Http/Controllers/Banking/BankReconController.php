<?php

namespace App\Http\Controllers\Banking;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Models\Activity;
use App\Models\Banking\BankRecon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BankReconController extends Controller
{
    public function index(Request $request)
    {
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => 'Bank Recons'],
        ];
        $organization = auser()->organization;

        $search = $request->get('search', '');

        $bankRecons = BankRecon::query()
            ->where('organization_id', $organization->id)
            ->withCount([
                'bankTransactions as payment_requests_count' => function ($q) {
                    $q->whereHas('paymentRequests');
                },
                'bankTransactions as invoices_count' => function ($q) {
                    $q->whereHas('invoices');
                },
                'bankTransactions as cash_vouchers_count' => function ($q) {
                    $q->whereHas('cashVouchers');
                },
                'bankTransactions as check_vouchers_count' => function ($q) {
                    $q->whereHas('checkVouchers');
                },
                'bankTransactions as telex_vouchers_count' => function ($q) {
                    $q->whereHas('telexVouchers');
                },
                'bankTransactions as disbursement_vouchers_count' => function ($q) {
                    $q->whereHas('disbursementVouchers');
                },
                'bankTransactions as budget_allocations_count' => function ($q) {
                    $q->whereHas('budgetAllocations');
                },
                'bankTransactions as sli_transactions_count' => function ($q) {
                    $q->whereHas('sliTransactions');
                },
                'bankTransactions as ar_count' => function ($q) {
                    $q->whereHas('acknowledgementReceipts');
                },
                'bankTransactions as other_inflows_count' => function ($q) {
                    $q->whereHas('otherInflows');
                },
            ])
            ->with(['bankAccount']) // avoid N+1
            ->search($search)
            ->latest()
            ->paginate(25); // keep filters/search

        return view('banking.recons.index', [
            'breadcrumbs' => $breadcrumbs,
            'bankRecons' => $bankRecons,
        ]);
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $bankRecon = BankRecon::where('code', decrypt($cipher))
            ->with([
                'bankAccount',
                'bankTransactions.paymentRequests',
                'bankTransactions.invoices',
                'bankTransactions.paymentRequests',
                'bankTransactions.cashVouchers',
                'bankTransactions.checkVouchers',
                'bankTransactions.telexVouchers',
                'bankTransactions.disbursementVouchers',
                'bankTransactions.budgetAllocations',
                'bankTransactions.sliTransactions',
                'bankTransactions.acknowledgementReceipts',
                'bankTransactions.otherInflows',
            ])
            ->firstOrFail();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => 'Bank Recons'],
            ['name' => "Bank Recon {$bankRecon->code}"],
            // ['link' => route($this->getReturnPath('index')), 'name' => $this->moduleTitlePlural],
            // ['link' => route($this->getReturnPath('show'), encrypt($invoice->code)), 'name' => "$this->moduleTitleSingular Entry details"],
            // ['name' => "Debit note for $invoice->code"],
        ];

        $activity = Activity::where('subject_type', BankRecon::class)
            ->where('subject_id', $bankRecon->id)
            ->where('event', 'created')
            ->where('log_name', 'bank_recons')
            ->first();

        $causer = $activity?->causer->full_name ?? 'System Generated';

        $bankTransaction = $bankRecon->bankTransactions;
        $bankAccount = $bankRecon->bankAccount;

        // Failsafe checker if existing
        if (
            ! $bankTransaction ||
            ! $bankAccount
        ) {
            throw ValidationException::withMessages([
                'bank_recon' => 'Invalid Bank Recon: Missing bank transaction or bank account.',
            ]);
        }

        // --- START: Normalize reconciled data ---
        $bankTransaction = $bankRecon->bankTransactions;
        $transactions = collect();
        $totalAllocated = 0;
        $totalOutstanding = 0;

        if ($bankTransaction) {
            $relationMap = [
                'paymentRequests' => 'Payment Request',
                'invoices' => 'Invoice',
                'cashVouchers' => 'Cash Voucher',
                'checkVouchers' => 'Check Voucher',
                'telexVouchers' => 'Telex Voucher',
                'disbursementVouchers' => 'Disbursement Voucher',
                'budgetAllocations' => 'Budget Allocation',
                'sliTransactions' => 'SLI Transaction',
                'acknowledgementReceipts' => 'Acknowledgement Receipt',
                'otherInflows' => 'Other Inflow',
            ];

            foreach ($relationMap as $relation => $typeLabel) {
                if (! method_exists($bankTransaction, $relation)) {
                    continue;
                }

                foreach ($bankTransaction->{$relation} as $item) {
                    $allocated = (float) ($item->pivot->allocated_amount ?? 0);
                    $outstanding = (float) ($item->pivot->outstanding_amount ?? 0);

                    $transactions->push([
                        'reference' => $item->code ?? $item->id,
                        'type' => $typeLabel,
                        'allocated' => $allocated,
                        'outstanding' => $outstanding,
                        'date' => $item->date ?? $bankTransaction->date ?? null,
                    ]);

                    $totalAllocated += $allocated;
                    $totalOutstanding += $outstanding;
                }
            }
        }

        $totals = [
            'allocated' => $totalAllocated,
            'outstanding' => $totalOutstanding,
            'reconciled' => $totalAllocated - $totalOutstanding,
        ];
        // --- END: Normalize reconciled data ---

        return view('banking.recons.show', [
            'breadcrumbs' => $breadcrumbs,
            'organization' => $organization,
            'activity' => $activity,
            'causer' => $causer,
            'bankRecon' => $bankRecon,
            'transactions' => $transactions,
            'totals' => $totals,
        ]);

    }

    public function destroy($id)
    {
        // $this->authorize('delete', BankAccount::class);
        $bankRecon = BankRecon::findOrFail($id);
        $bankAccount = $bankRecon->bankAccount;
        $bankRecon->delete();

        return redirect()->route(userside().'.bank-recons.index', encrypt($bankAccount->id))
            ->withSuccess('Successfully Deleted Bank Recon');
    }

    public function batchDelete(BulkActionsRequest $request)
    {

        $bulkids = explode(',', $request->bulkids);
        $bankRecons = BankRecon::findOrFail($bulkids);

        foreach ($bankRecons as $recon) {
            $recon->delete();
        }

        return redirect()->route(userside().'.bank-recons.index')
            ->withSuccess('Selected entries have been deleted!');
    }
}
