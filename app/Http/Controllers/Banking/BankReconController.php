<?php

namespace App\Http\Controllers\Banking;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Banking\BankRecon;
use Illuminate\Http\Request;

class BankReconController extends Controller
{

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
                'bankTransactions.acknowledgementReceipts',
                'bankTransactions.otherInflows',
            ])
            ->firstOrFail();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => "Bank Recon {$bankRecon->code}"]
            // ['link' => route($this->getReturnPath('index')), 'name' => $this->moduleTitlePlural],
            // ['link' => route($this->getReturnPath('show'), encrypt($invoice->code)), 'name' => "$this->moduleTitleSingular Entry details"],
            // ['name' => "Debit note for $invoice->code"],
        ];

        $activity = Activity::where('subject_type', BankRecon::class)
                ->where('subject_id', $bankRecon->id)
                ->where('event', 'created')
                ->where('log_name', 'bank_recons')
                ->first();

        $causer = $activity?->causer->full_name ?? "System Generated";

        $bankTransaction = $bankRecon->bankTransactions;

        // --- START: Normalize reconciled data ---
        $bankTransaction = $bankRecon->bankTransactions;
        $transactions = collect();
        $totalAllocated = 0;
        $totalOutstanding = 0;

        if ($bankTransaction) {
            $relationMap = [
                'paymentRequests'         => 'Payment Request',
                'invoices'                => 'Invoice',
                'cashVouchers'            => 'Cash Voucher',
                'checkVouchers'           => 'Check Voucher',
                'telexVouchers'           => 'Telex Voucher',
                'disbursementVouchers'    => 'Disbursement Voucher',
                'budgetAllocations'       => 'Budget Allocation',
                'acknowledgementReceipts' => 'Acknowledgement Receipt',
                'otherInflows'            => 'Other Inflow',
            ];

            foreach ($relationMap as $relation => $typeLabel) {
                if (!method_exists($bankTransaction, $relation)) continue;

                foreach ($bankTransaction->{$relation} as $item) {
                    $allocated = (float) ($item->pivot->allocated_amount ?? 0);
                    $outstanding = (float) ($item->pivot->outstanding_amount ?? 0);

                    $transactions->push([
                        'reference'   => $item->code ?? $item->id,
                        'type'        => $typeLabel,
                        'allocated'   => $allocated,
                        'outstanding' => $outstanding,
                        'date'        => $item->date ?? $bankTransaction->date ?? null,
                    ]);

                    $totalAllocated += $allocated;
                    $totalOutstanding += $outstanding;
                }
            }
        }

        $totals = [
            'allocated'   => $totalAllocated,
            'outstanding' => $totalOutstanding,
            'reconciled'  => $totalAllocated - $totalOutstanding,
        ];
        // --- END: Normalize reconciled data ---

        return view('banking.recons.show', [
            'breadcrumbs' => $breadcrumbs,
            'organization' => $organization,
            'activity' => $activity,
            'causer' => $causer,
            'bankRecon' => $bankRecon,
            'transactions' => $transactions,
            'totals' => $totals
        ]);

    }
}
