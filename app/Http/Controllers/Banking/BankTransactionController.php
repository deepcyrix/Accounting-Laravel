<?php

namespace App\Http\Controllers\Banking;

use App\Exports\Banking\BankTransactionExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Banking\BankTransactionStoreRequest;
use App\Http\Requests\Banking\BankTransactionUpdateRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Imports\BankTransactionImport;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessImport;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankRecon;
use App\Models\Banking\BankStatement;
use App\Models\Banking\BankTransaction;
use App\Models\ConversionRate;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\MediaFile;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\SliTransaction;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use App\Services\Banking\BankTransactionSequencer;
use App\Services\Banking\BankTransactionVarianceQuery;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BankTransactionController extends Controller
{
    public function index(Request $request, $cipher = null)
    {
        $this->authorize('view-any', BankTransaction::class);
        $organization = auser()->organization;
        if ($cipher != null) {
            $bankAcct = BankAccount::organizationWide()->find(decrypt($cipher));
        } else {
            $bankAcct = BankAccount::organizationWide()->active()->latest()->first();
        }

        if (! $bankAcct) {
            return redirect()
                ->route(userside().'.bank-accounts.index')
                ->withInfo('Please create Bank Account first..');
        }

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => $organization->name],
            ['link' => route(userside().'.bank-accounts.index'), 'name' => 'Banks Accounts'],
            ['name' => $bankAcct?->bank_filter],
        ];

        $bankAcctId = $bankAcct->id;
        // $year = $request->query('year') ?? date('Y');

        session()->forget(['bank_account_id']);
        session()->put('bank_account_id', $bankAcctId);

        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'creator',
                'accountType',
                'bank',
            ])
            ->active()
            ->get();

        $search = $request->get('search', '');
        $perPage = $request->get('perPage', 15);
        $daterange = $request->get('daterange');

        if (! $daterange) {
            $start = Carbon::today()->subMonths(3)->format('m/d/Y');
            $end = Carbon::today()->format('m/d/Y');

            $daterange = $start.' - '.$end;
        }

        if ($request->has('daterange')) {
            $ranges = explode(' - ', $daterange);
            $startDate = Carbon::createFromFormat('m/d/Y', $ranges[0])->startOfDay();
            $endDate = Carbon::createFromFormat('m/d/Y', $ranges[1])->endOfDay();

            $request->merge([
                'startDate' => $startDate,
                'endDate' => $endDate,
            ]);
        }

        $transactionsWithVariance = (new BankTransactionVarianceQuery)->forAccount(
            $organization->id,
            $bankAcctId,
            $bankAcct->opening_balance
        );

        $transactionsQuery = BankTransaction::query()
            ->fromSub($transactionsWithVariance, 'bank_transactions')
            ->with([
                'bankAccount',
                'creator',
                'transactionable',
            ])
            ->organizationWide()
            ->whereBankAccountId($bankAcctId)
            // Date Range Filter
            ->when($request->get('startDate') && $request->get('endDate'), function ($q) use ($request) {
                $startDate = Carbon::parse($request->get('startDate'))->format('Y-m-d');
                $endDate = Carbon::parse($request->get('endDate'))->format('Y-m-d');
                $q->whereBetween('date', [$startDate, $endDate]);
            })
            // Transaction type Filter
            ->when($request->get('transaction_type'), function ($query) use ($request) {
                if ($request->get('transaction_type') == 'withdrawal') {
                    $query->where('withdrawal', '!=', 0);
                } elseif ($request->get('transaction_type') == 'deposit') {
                    $query->where('deposit', '!=', 0);
                }
            })
            // Transaction Min and Max
            ->when($request->get('trans-amt-min') || $request->get('trans-amt-max'), function ($query) use ($request) {
                $min = $this->parseMoney($request->get('trans-amt-min'));
                $max = $this->parseMoney($request->get('trans-amt-max'));
                $transactionType = $request->get('transaction_type');

                if (! $min && ! $max) {
                    return;
                }

                $applyAmountRange = function ($amountQuery, string $column) use ($min, $max) {
                    if ($min && $max) {
                        return $amountQuery->whereBetween($column, [$min, $max]);
                    }

                    if ($min) {
                        return $amountQuery->where($column, '>=', $min);
                    }

                    return $amountQuery->where($column, '<=', $max);
                };

                if ($transactionType === 'withdrawal') {
                    $applyAmountRange($query, 'withdrawal');
                } elseif ($transactionType === 'deposit') {
                    $applyAmountRange($query, 'deposit');
                } else {
                    $query->where(function ($amountQuery) use ($applyAmountRange) {
                        $amountQuery->where(function ($withdrawalQuery) use ($applyAmountRange) {
                            $applyAmountRange($withdrawalQuery, 'withdrawal');
                        })->orWhere(function ($depositQuery) use ($applyAmountRange) {
                            $applyAmountRange($depositQuery, 'deposit');
                        });
                    });
                }
            })
            // Recon Status Filter
            ->when($request->get('recon_status'), function ($query) use ($request) {
                $query->where('recon_status', $request->get('recon_status'));
            })
            // With Remarks Filter
            ->when($request->get('with_remarks'), function ($query) {
                $query->where('remarks', '!=', null);
            })
            // ->when($request->get('with_conversion'), function($query) use ($request) {
            //     $query->where('conversion_rate', '!=', null);
            // })
            ->when($request->get('with_sourceDoc'), function ($query) {
                $query->whereHas('bankStatements');
            })
            ->search($search)
            ->journalEntryFilter($request->has_journal_entry, 'balance')
            ->orderBy('date')
            ->orderBy('level')
            ->orderBy('id');
        // ->paginate($perPage)
        // ->withQueryString();

        $unreconciledTransactionCount = (clone $transactionsQuery)
            ->whereBankAccountId($bankAcctId)
            ->where('recon_status', 'unreconciled')
            ->count();
        // Total Counter
        $latestRunningBalance = (clone $transactionsQuery)
            ->reorder()
            ->orderByDesc('date')
            ->orderByDesc('level')
            ->orderByDesc('id')
            ->value('balance') ?? $bankAcct->opening_balance;
        $bankInflowsTotal = $transactionsQuery->sum('deposit');
        $bankOutflowsTotal = $transactionsQuery->sum('withdrawal');

        if ($request->get('tab') == 'unreconciledTransactions') {
            $transactionsQuery = $transactionsQuery
                ->whereBankAccountId($bankAcctId)
                ->where('recon_status', 'unreconciled');
        }

        $varianceCount = (clone $transactionsQuery)
            ->whereRaw('ABS(bank_transactions.balance_variance) >= 0.01')
            ->count();

        if ($request->boolean('variance_only')) {
            $transactionsQuery->whereRaw('ABS(bank_transactions.balance_variance) >= 0.01');
        }

        $iso_code = $bankAcct->currency->iso_code;

        $conversionRate = ConversionRate::query()->where('date', '=', date('Y-m-d'))->first()?->amount;

        $transactions = $transactionsQuery
            ->whereBankAccountId($bankAcctId)
            ->paginate($perPage);
        $transactions->setCollection($transactions->groupBy('viewDate'));

        return view(
            'banking.transactions.new-index',
            compact(
                'breadcrumbs',
                'organization',
                'bankAccounts',
                'bankAcct',
                'transactions',
                'unreconciledTransactionCount',
                'transactionsQuery',
                'conversionRate',
                'latestRunningBalance',
                'bankInflowsTotal',
                'bankOutflowsTotal',
                'varianceCount',
                'iso_code',
            )
        );
    }

    private function parseMoney($value)
    {
        // Remove commas and convert to float
        return $value ? floatval(str_replace(',', '', $value)) : null;
    }

    public function store(BankTransactionStoreRequest $request)
    {
        $this->authorize('create', BankTransaction::class);
        $validated = $request->validated();
        $organization = auser()->organization;
        $bankAcct = BankAccount::findOrFail($request->bank_account_id);

        $runningEntry = BankTransaction::accountWide($bankAcct->id)
            ->dateWide($request->transaction_date)
            ->latest()
            ->first();

        $requestDate = Carbon::parse($request->transaction_date);
        $beginningDate = Carbon::parse($bankAcct->opening_date);

        // case: request date should be greater than or equal to beginning balance date
        if ($beginningDate > $requestDate) {
            return redirect()
                ->back()
                ->withDanger('Cannot create entry when entered date is less than beginning balance date');
        }

        // case: transaction type is withdrawal
        if ($request->txntype == 'withdrawal') {
            $latestEntry = BankTransaction::accountWide($bankAcct->id)
                ->latestDateWide($request->transaction_date) // get runing entry by date
                ->latest()
                ->first();
            if ($latestEntry == null) {
                $latestBalance = $bankAcct->opening_balance;
            } else {
                $latestBalance = $latestEntry?->balance;
            }
            if ($latestBalance < $request->withdrawal) {
                return redirect()
                    ->back()
                    ->withDanger('Cannot create withdraw entry when entry balance will result negative');
            }
            if ($runningEntry) {
                // case: if request date is equal to running entry and current running entry is not zero
                if ($requestDate == $runningEntry->date && $runningEntry->balance < $request->withdrawal) {
                    return redirect()
                        ->back()
                        ->withDanger('Cannot create withdraw entry when entry balance is negative');
                }
                // case: transaction type is withdrawal and balance is zero
                if ($runningEntry->balance == 0) {
                    return redirect()
                        ->back()
                        ->withDanger('Cannot create withdraw entry when running balance is 0.00');
                }
            }

        }

        $bt = new BankTransaction;
        $bt->organization_id = auser()->active_organization_id;
        $bt->bank_account_id = $bankAcct->id;
        $bt->date = $request->transaction_date;
        $bt->desc = $request->description;
        $bt->withdrawal = $request->withdrawal;
        $bt->deposit = $request->deposit;
        $bt->vat_input = $request->vat_input;
        $bt->vat_output = $request->vat_output;
        $bt->remarks = $request->remarks;
        $bt->balance = $request->balance;
        $bt->reference = $request->reference;
        $bt->conversion_rate = $request->conversion_rate;
        $bt->creator_id = auser()->id;
        $bt->save();

        if (request()->hasFile('source_doc') || request()->get('document_link')) {
            $bs = new BankStatement;
            $bs->date = $request->statement_date;
            $bs->ref = $request->statement_reference;
            $bs->description = $request->statement_description;
            $bs->remarks = $request->statement_remarks;
            $bs->bank_account_id = $bankAcct->id;
            $bs->bank_transaction_id = $bt->id;
            $bs->save();

            $uuid = Str::uuid();
            $originalFilename = null;
            $path = null;
            $basicName = null;

            if (request()->hasFile('source_doc')) {
                $file = $request->file('source_doc');

                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $obfuscateFilename = obfuscate($originalFilename);
                $combinedName = $originalFilename.'_'.$obfuscateFilename;
                $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();

                $fileName = obfuscate($organization->code).'/bank-sources/ff/'.$basicName;
                $path = $fileName;
                storeSftpFile($path, $file);
            }

            $media = new MediaFile([
                'name' => $basicName ?? "$bt->code - Document",
                'uuid' => $uuid,
                'attachment' => $path,
                'document_link' => $request->document_link,
                'type' => 'ff',
                'creator_id' => auser()->id,
            ]);
            $bs->attachments()->save($media);
        }

        return redirect()->back()
            ->withSuccess('Successfully Created Bank Transaction and updated bank balance for '.date('F j, Y', strtotime($request->transaction_date)));
    }

    public function edit($cipher)
    {
        $ba = BankTransaction::whereCode(decrypt($cipher))->first();

        return response()->json($ba);
    }

    public function update(BankTransactionUpdateRequest $request, $cipher)
    {
        $this->authorize('update', BankTransaction::class);

        $validated = $request->validated();
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $bankAcct = BankAccount::findOrFail($request->bank_account_id);
        $bt = BankTransaction::organizationWide()->where('code', $decipher)->firstOrFail();

        DB::transaction(function () use ($request, $bt) {
            $bt->desc = $request->description;
            $bt->withdrawal = $request->withdrawal;
            $bt->deposit = $request->deposit;
            $bt->vat_input = $request->vat_input;
            $bt->vat_output = $request->vat_output;
            $bt->remarks = $request->remarks;
            $bt->balance = $request->balance;
            $bt->reference = $request->reference;
            $bt->conversion_rate = $request->conversion_rate;
            $bt->save();

            $transactionDate = $bt->getRawOriginal('date');
            $subsequentTransactions = BankTransaction::query()
                ->where('organization_id', $bt->organization_id)
                ->where('bank_account_id', $bt->bank_account_id)
                ->where(function ($query) use ($bt, $transactionDate) {
                    $query->where('date', '>', $transactionDate)
                        ->orWhere(function ($sameDateQuery) use ($bt, $transactionDate) {
                            $sameDateQuery->where('date', $transactionDate)
                                ->where(function ($sameDateLevelQuery) use ($bt) {
                                    $sameDateLevelQuery->where('level', '>', $bt->level)
                                        ->orWhere(function ($sameLevelQuery) use ($bt) {
                                            $sameLevelQuery->where('level', $bt->level)
                                                ->where('id', '>', $bt->id);
                                        });
                                });
                        });
                })
                ->orderBy('date')
                ->orderBy('level')
                ->orderBy('id')
                ->get([
                    'id',
                    'date',
                    'level',
                    'deposit',
                    'withdrawal',
                    'balance',
                    'recon_status',
                ]);

            $balanceUpdates = (new BankTransactionSequencer)->recalculateBalances(
                $subsequentTransactions->map(fn ($transaction) => $transaction->getAttributes())->all(),
                $bt->getRawOriginal('balance')
            );

            foreach ($balanceUpdates as $balanceUpdate) {
                DB::table('bank_transactions')
                    ->where('id', $balanceUpdate['id'])
                    ->where('organization_id', $bt->organization_id)
                    ->where('bank_account_id', $bt->bank_account_id)
                    ->update(['balance' => $balanceUpdate['balance']]);
            }
        });

        $bs = $bt->bankStatements->first();
        if ($bs) {
            $bs->date = $request->statement_date;
            $bs->ref = $request->statement_reference;
            $bs->description = $request->statement_description;
            $bs->remarks = $request->statement_remarks;
            $bs->bank_account_id = $bankAcct->id;
            $bs->bank_transaction_id = $bt->id;
            $bs->save();
        } else {
            if (request()->hasFile('source_doc') || $request->document_link) {
                $bs = new BankStatement;
                $bs->date = $request->statement_date;
                $bs->ref = $request->statement_reference;
                $bs->description = $request->statement_description;
                $bs->remarks = $request->statement_remarks;
                $bs->bank_account_id = $bankAcct->id;
                $bs->bank_transaction_id = $bt->id;
                $bs->save();
            }
        }

        if (request()->hasFile('source_doc') || $request->document_link) {
            $uuid = Str::uuid();
            $originalFilename = null;
            $path = null;
            $basicName = null;

            // $btsd = $bs->attachments()->whereType('ff')->first();

            $media = MediaFile::where('uuid', $bs->ff_uuid)->first();
            if (! $media) {
                $media = new MediaFile;
                $media->name = "$bt->code - Document";
                $media->uuid = $uuid;
                $media->type = 'ff';
                $media->creator_id = auser()->id;
            }

            if (request()->hasFile('source_doc')) {
                foreach ($bs->attachments()->whereType('ff')->get() as $btsd) {
                    if ($btsd->attachment) {
                        if ($btsd && sftpFileExists($btsd->attachment)) {
                            deleteSftpFile($btsd->attachment);
                        }
                    }
                }

                $file = $request->file('source_doc');

                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $obfuscateFilename = obfuscate($originalFilename);
                $combinedName = $originalFilename.'_'.$obfuscateFilename;
                $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();

                $fileName = obfuscate($organization->code).'/bank-sources/ff/'.$basicName;
                $path = $fileName;
                storeSftpFile($path, $file);
            }
            $media->name = $originalFilename ?? $media->name;
            $media->document_link = $request->document_link;
            $media->attachment = $path != null ? $path : $media->attachment;
            $media->saveQuietly();

            if ($bs->attachments()->count() == 0) {
                $bs->attachments()->save($media);
            }
        }

        return redirect()
            // ->route(userside() . '.bank-transactions.index')
            ->back()
            ->withSuccess('Successfully Updated Bank Transaction');
    }

    public function destroy($id)
    {
        $this->authorize('delete', BankTransaction::class);

        $bt = BankTransaction::findOrFail($id);
        if ($bt->recon_status == 'reconciled') {
            return redirect()
                ->route(userside().'.bank-transactions.index')
                ->withWarning('Cannot Delete Transaction when reconciled');
        }
        $bt->delete();

        return redirect()
            ->back()
            // ->route(userside() . '.bank-transactions.index')
            ->withSuccess('Successfully Deleted Bank Transaction');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('deleteAny', BankTransaction::class);
        $bulkids = explode(',', $request->bulkids);
        $bts = BankTransaction::find($bulkids);

        $deletedCount = 0;
        $skippedCount = 0;

        foreach ($bts as $bt) {
            // Check if transaction is reconciled or confirmed
            if ($bt->recon_status === 'reconciled') {
                $skippedCount++;

                continue;
            }

            $bt->delete();
            $deletedCount++;
        }

        // Build dynamic message
        $message = "Deleted: {$deletedCount} bank transaction(s)";
        if ($skippedCount > 0) {
            $message .= ", skipped: {$skippedCount} (reconciled)";
        }

        return redirect()
            ->back()
            ->withInfo($message);
    }

    public function archives(Request $request, $cipher = null)
    {
        $this->authorize('archive', BankTransaction::class);
        $organization = auser()->organization;
        if ($cipher != null) {
            $bankAcct = BankAccount::findOrFail(decrypt($cipher));
        } else {
            $bankAcct = BankAccount::organizationWide()->active()->latest()->first();
        }
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route(userSide().'.bank-transactions.index', encrypt($bankAcct->id)), 'name' => 'Bank Transactions'],
            ['name' => "Bank Transactions Archives for $bankAcct->bank_filter"],
        ];

        $search = $request->get('search', '');
        $perPage = $request->get('perPage', 15);
        $transactionsQuery = BankTransaction::onlyTrashed()
            ->with([
                'bankAccount',
                'creator',
                'transactionable',
            ])
            ->organizationWide()
            ->whereBankAccountId($bankAcct->id)
            // ->whereYear('date', $year)
            // Date Range Filter
            ->when($request->get('startDate') && $request->get('endDate'), function ($q) use ($request) {
                $startDate = Carbon::parse($request->get('startDate'))->format('Y-m-d');
                $endDate = Carbon::parse($request->get('endDate'))->format('Y-m-d');
                $q->whereBetween('date', [$startDate, $endDate]);
            })
            ->search($search)
            ->orderBy('date', 'desc')
            ->orderBy('level', 'desc');

        $iso_code = $bankAcct->currency->iso_code;

        $transactions = $transactionsQuery->paginate($perPage);
        $transactions->setCollection($transactions->groupBy('viewDate'));
        if ($request->ajax()) {
            return view('banking.transactions.table-archives', ['transactions' => $transactions]);
        }

        return view(
            'banking.transactions.archives',
            compact(
                'breadcrumbs',
                'transactions',
                'bankAcct',
                'iso_code'
            )
        );
    }

    public function forceDelete($id, $cipher = null)
    {
        if ($cipher != null) {
            $bankAcct = BankAccount::findOrFail(decrypt($cipher));
        } else {
            $bankAcct = BankAccount::organizationWide()->active()->latest()->first();
        }

        $transaction = BankTransaction::organizationWide()
            ->withTrashed()
            ->where('id', $id)->firstOrFail();
        $this->authorize('force-delete', $transaction, BankTransaction::class);

        $transaction->forceDelete();

        return redirect()
            ->route(userSide().'.bank-transactions.archives', $cipher)
            ->withSuccess('Bank Transaction entry deleted!');
    }

    public function restore($id, $cipher = null)
    {
        if ($cipher != null) {
            $bankAcct = BankAccount::findOrFail(decrypt($cipher));
        } else {
            $bankAcct = BankAccount::organizationWide()->active()->latest()->first();
        }

        $transaction = BankTransaction::organizationWide()->withTrashed()->findOrFail($id);
        $this->authorize('restore', $transaction, BankTransaction::class);

        $transaction->restore();
        tracelog($transaction, 'restored');

        return redirect()
            ->route(userSide().'.bank-transactions.archives', $cipher)
            ->withSuccess('Bank Transaction entry has been restored successfully!');
    }

    public function unreconciled(Request $request, $cipher = null)
    {
        $bankTransaction = BankTransaction::where('code', decrypt($cipher))->firstOrFail();
        $this->authorize('reconcile', $bankTransaction, BankTransaction::class);

        DB::transaction(function () use ($bankTransaction) {
            $bankRecon = $bankTransaction->bankRecon;

            $bankRecon->delete();

        });

        return redirect()
            ->back()
            // ->route(userside() . '.bank-transactions.index')
            ->withSuccess('Bank Transaction has been successfully unreconciled!');
    }

    public function reconciled(Request $request, $cipher = null)
    {
        // dd($request->all(), $selectedReconcileds);
        $selectedReconcileds = json_decode($request->selectedReconcileds);
        $bankTransaction = BankTransaction::where('code', decrypt($cipher))->firstOrFail();
        $this->authorize('reconcile', $bankTransaction, BankTransaction::class);
        $bankRecon = $bankTransaction->bankRecon;

        if (empty($bankRecon)) {
            $bankRecon = new BankRecon;
            $bankRecon->bank_account_id = $bankTransaction->bankAccount->id;
            $bankRecon->organization_id = $bankTransaction->organization_id;
            $bankRecon->save();
        }
        $bankTransaction->bank_recon_id = $bankRecon->id;
        $bankTransaction->saveQuietly();

        $selectedCodes = [];
        foreach ($selectedReconcileds as $reconciled) {
            $selectedCodes[] = $reconciled->code;
        }
        // Get currently attached
        $currentInvoiceCodes = $bankTransaction->invoices()->pluck('invoices.code')->toArray();
        $currentReceiptCodes = $bankTransaction->acknowledgementReceipts()->pluck('acknowledgement_receipts.code')->toArray();
        $currentOtherInflowCodes = $bankTransaction->otherInflows()->pluck('other_inflows.code')->toArray();

        $currentPaymentRequestCodes = $bankTransaction->paymentRequests()->pluck('payment_requests.code')->toArray();
        $currentBudgetAllocationCodes = $bankTransaction->budgetAllocations()->pluck('budget_allocations.code')->toArray();
        $currentSliTransactionCodes = $bankTransaction->sliTransactions()->pluck('sli_transactions.code')->toArray();

        $currentCashVoucherCodes = $bankTransaction->cashVouchers()->pluck('cash_vouchers.code')->toArray();
        $currentCheckVoucherCodes = $bankTransaction->checkVouchers()->pluck('check_vouchers.code')->toArray();
        $currentTelexVoucherCodes = $bankTransaction->telexVouchers()->pluck('telex_vouchers.code')->toArray();
        $currentDisbursementCodes = $bankTransaction->disbursementVouchers()->pluck('vouchers.code')->toArray();

        // Detach invoices that are not in selectedReconcileds
        $invoicesToDetach = array_diff($currentInvoiceCodes, $selectedCodes);
        foreach ($invoicesToDetach as $code) {
            $invoiceDetach = Invoice::where('code', $code)->first();
            if ($invoiceDetach) {
                $bankTransaction->invoices()->detach($invoiceDetach->id);
            }
        }

        // Detach acknowledgement receipts that are not in selectedReconcileds
        $currentReceiptCodes = array_diff($currentReceiptCodes, $selectedCodes);
        foreach ($currentReceiptCodes as $code) {
            $receiptDetach = AcknowledgementReceipt::where('code', $code)->first();
            if ($receiptDetach) {
                $bankTransaction->acknowledgementReceipts()->detach($receiptDetach->id);
            }
        }

        // Detach other inflows that are not in selectedReconcileds
        $otherInflowsToDetach = array_diff($currentOtherInflowCodes, $selectedCodes);
        foreach ($otherInflowsToDetach as $code) {
            $otherInflowDetach = OtherInflow::where('code', $code)->first();
            if ($otherInflowDetach) {
                $bankTransaction->otherInflows()->detach($otherInflowDetach->id);
            }
        }

        // Detach payment requests that are not in selectedReconcileds
        $paymentRequestsToDetach = array_diff($currentPaymentRequestCodes, $selectedCodes);
        foreach ($paymentRequestsToDetach as $code) {
            $paymentRequestDetach = PaymentRequest::where('code', $code)->first();
            if ($paymentRequestDetach) {
                $bankTransaction->paymentRequests()->detach($paymentRequestDetach->id);
            }
        }

        // Detach budget allocations that are not in selectedReconcileds
        $budgetAllocationToDetach = array_diff($currentBudgetAllocationCodes, $selectedCodes);
        foreach ($budgetAllocationToDetach as $code) {
            $budgetAllocationDetach = BudgetAllocation::where('code', $code)->first();
            if ($budgetAllocationDetach) {
                $bankTransaction->paymentRequests()->detach($budgetAllocationDetach->id);
            }
        }

        $sliTransactionsToDetach = array_diff($currentSliTransactionCodes, $selectedCodes);
        foreach ($sliTransactionsToDetach as $code) {
            $sliTransaction = SliTransaction::organizationWide()->where('code', $code)->first();
            if ($sliTransaction) {
                $bankTransaction->sliTransactions()->detach($sliTransaction->id);
            }
        }

        // Detach cash vouchers that are not in selectedReconcileds
        $cashVouchersToDetach = array_diff($currentCashVoucherCodes, $selectedCodes);
        foreach ($cashVouchersToDetach as $code) {
            $cashVoucherDetach = CashVoucher::where('code', $code)->first();
            if ($cashVoucherDetach) {
                $bankTransaction->cashVouchers()->detach($cashVoucherDetach->id);
            }
        }

        // Detach check vouchers that are not in selectedReconcileds
        $checkVouchersToDetach = array_diff($currentCheckVoucherCodes, $selectedCodes);
        foreach ($checkVouchersToDetach as $code) {
            $checkVoucherDetach = CheckVoucher::where('code', $code)->first();
            if ($checkVoucherDetach) {
                $bankTransaction->checkVouchers()->detach($checkVoucherDetach->id);
            }
        }

        // Detach telex vouchers that are not in selectedReconcileds
        $telexVouchersToDetach = array_diff($currentTelexVoucherCodes, $selectedCodes);
        foreach ($telexVouchersToDetach as $code) {
            $telexVoucherDetach = TelexVoucher::where('code', $code)->first();
            if ($telexVoucherDetach) {
                $bankTransaction->telexVouchers()->detach($telexVoucherDetach->id);
            }
        }

        // Detach disbursement vouchers that are not in selectedReconcileds
        $disbursementVouchersToDetach = array_diff($currentDisbursementCodes, $selectedCodes);
        foreach ($disbursementVouchersToDetach as $code) {
            $disbursementVoucherDetach = Voucher::where('code', $code)->first();
            if ($disbursementVoucherDetach) {
                $bankTransaction->disbursementVouchers()->detach($disbursementVoucherDetach->id);
            }
        }

        foreach ($selectedReconcileds as $reconciled) {
            // Inflow Models Start
            if ($bankTransaction->deposit > 0) {
                $invoice = Invoice::organizationWide()
                    ->with('histories', function ($query) {
                        $query->wherehas('acknowledgementReceipts');
                    })
                    ->where('code', $reconciled->code)
                    ->first();
                if ($invoice) {
                    $remainingAmount = $reconciled->allocated_amount;
                    $arAllocations = []; // store cumulative allocations per AR ID

                    foreach ($invoice->histories as $history) {
                        $historyAmount = $history->amount;

                        // Determine allocation for this history
                        $allocatable = max(0, $historyAmount);
                        $allocatedAmount = min($remainingAmount, $allocatable);

                        $remainingAmount -= $allocatedAmount;

                        // --- AUTO-RECONCILE RELATED ARs ---
                        foreach ($history->acknowledgementReceipts as $receipt) {
                            $receiptId = $receipt->id;
                            $receiptAmount = (float) $receipt->pivot->amount;

                            // Check existing total allocations (exclude current bank transaction)
                            $arTotalAllocated = $receipt->bankTransactions()
                                ->wherePivot('bank_transaction_id', '!=', $bankTransaction->id)
                                ->sum('allocated_amount');

                            // Compute available balance
                            $availableForThisAR = max(0, $receiptAmount - $arTotalAllocated);

                            // Determine how much of this allocation to apply to this AR
                            $allocationForThisAR = min($allocatedAmount, $availableForThisAR);

                            // Accumulate allocations per AR (in case AR appears multiple times)
                            if (! isset($arAllocations[$receiptId])) {
                                $arAllocations[$receiptId] = [
                                    'receipt' => $receipt,
                                    'allocated_amount' => 0,
                                    'outstanding_amount' => 0,
                                ];
                            }

                            $arAllocations[$receiptId]['allocated_amount'] += $allocationForThisAR;

                            // Outstanding after total allocations
                            $totalAllocated = $arTotalAllocated + $arAllocations[$receiptId]['allocated_amount'];
                            $arAllocations[$receiptId]['outstanding_amount'] = max(0, $receiptAmount - $totalAllocated);
                        }

                        // Stop early if fully allocated
                        if ($remainingAmount <= 0) {
                            break;
                        }
                    }

                    // --- AFTER LOOP: sync all AR allocations ---
                    foreach ($arAllocations as $data) {
                        $receipt = $data['receipt'];
                        $receipt->bankTransactions()->syncWithoutDetaching([
                            $bankTransaction->id => [
                                'allocated_amount' => $data['allocated_amount'],
                                'outstanding_amount' => $data['outstanding_amount'],
                            ],
                        ]);
                    }

                    if (! $invoice->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $invoice->bankTransactions()->attach(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    } elseif ($invoice->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $invoice->bankTransactions()->updateExistingPivot(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    }
                }

                $receipt = AcknowledgementReceipt::organizationWide()
                    ->where('code', $reconciled->code)
                    ->first();
                if ($receipt) {
                    if (! $receipt->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $receipt->bankTransactions()->attach(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    } elseif ($receipt->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $receipt->bankTransactions()->updateExistingPivot(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    }
                }

                $otherInflow = OtherInflow::organizationWide()
                    ->where('code', $reconciled->code)
                    ->first();
                if ($otherInflow) {
                    if (! $otherInflow->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $otherInflow->bankTransactions()->attach(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                        $otherInflow->received_date = $bankTransaction->date;
                        $otherInflow->saveQuietly();
                        $otherInflow->setCompleted(); // Observer Event
                    } elseif ($otherInflow->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $otherInflow->bankTransactions()->updateExistingPivot(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                        $otherInflow->received_date = $bankTransaction->date;
                        $otherInflow->saveQuietly();
                        $otherInflow->setCompleted(); // Observer Event
                    }
                }
            }

            // Inflow Models End

            // Outflow Models Start
            if ($bankTransaction->withdrawal > 0) {
                $paymentRequest = PaymentRequest::organizationWide()
                    ->with([
                        'cashVouchers',
                        'checkVouchers',
                        'telexVouchers',
                        'disbursementVouchers',
                    ])
                    ->where('code', $reconciled->code)
                    ->first();
                if ($paymentRequest) {
                    $remainingAmount = $reconciled->allocated_amount;
                    foreach ($paymentRequest->relatedVoucher() as $voucher) {

                        $totalAllocatedAmount = $voucher->bankTransactions()->get()->sum(function ($transaction) {
                            return $transaction->pivot->allocated_amount;
                        });
                        $allocatedAmount = min($remainingAmount, floatval($voucher->getAmount() - $totalAllocatedAmount));
                        $partialAllocatedAmount = $allocatedAmount + $totalAllocatedAmount;
                        $outstandingBalance = $voucher->getAmount() - $partialAllocatedAmount;

                        $remainingAmount -= $allocatedAmount;
                        if (! $voucher->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                            $voucher->bankTransactions()->attach(
                                $bankTransaction,
                                [
                                    'outstanding_amount' => $outstandingBalance,
                                    'allocated_amount' => $allocatedAmount,
                                ]
                            );
                        } elseif ($voucher->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                            $voucher->bankTransactions()->updateExistingPivot(
                                $bankTransaction,
                                [
                                    'outstanding_amount' => $outstandingBalance,
                                    'allocated_amount' => $allocatedAmount,
                                ]
                            );
                        }
                    }
                    if (! $paymentRequest->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $paymentRequest->bankTransactions()->attach(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    } elseif ($paymentRequest->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $paymentRequest->bankTransactions()->updateExistingPivot(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    }
                }
                $budgetAllocation = BudgetAllocation::organizationWide()
                    ->where('code', $reconciled->code)
                    ->first();
                if ($budgetAllocation) {
                    if (! $budgetAllocation->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $budgetAllocation->bankTransactions()->attach(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                        $budgetAllocation->processed_date = $bankTransaction->date;
                        $budgetAllocation->save();
                        $budgetAllocation->setCompleted(); // Observer Event
                    } elseif ($budgetAllocation->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $budgetAllocation->bankTransactions()->updateExistingPivot(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                        $budgetAllocation->processed_date = $bankTransaction->date;
                        $budgetAllocation->save();
                        $budgetAllocation->setCompleted(); // Observer Event
                    }
                }

                $sliTransaction = $bankTransaction->withdrawal > 0
                    ? SliTransaction::organizationWide()->where('code', $reconciled->code)->first()
                    : null;
                if ($sliTransaction) {
                    $pivot = [
                        'outstanding_amount' => $reconciled->outstanding_balance,
                        'allocated_amount' => $reconciled->allocated_amount,
                    ];

                    if ($sliTransaction->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $sliTransaction->bankTransactions()->updateExistingPivot($bankTransaction, $pivot);
                    } else {
                        $sliTransaction->bankTransactions()->attach($bankTransaction, $pivot);
                    }
                }

                $cashVoucher = CashVoucher::organizationWide()
                    ->where('code', $reconciled->code)
                    ->first();
                if ($cashVoucher) {
                    if (! $cashVoucher->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $cashVoucher->bankTransactions()->attach(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    } elseif ($cashVoucher->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $cashVoucher->bankTransactions()->updateExistingPivot(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    }
                }

                $checkVoucher = CheckVoucher::organizationWide()
                    ->where('code', $reconciled->code)
                    ->first();
                if ($checkVoucher) {
                    if (! $checkVoucher->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $checkVoucher->bankTransactions()->attach(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    } elseif ($checkVoucher->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $checkVoucher->bankTransactions()->updateExistingPivot(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    }
                }

                $telexVoucher = TelexVoucher::organizationWide()
                    ->where('code', $reconciled->code)
                    ->first();
                if ($telexVoucher) {
                    if (! $telexVoucher->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $telexVoucher->bankTransactions()->attach(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    } elseif ($telexVoucher->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $telexVoucher->bankTransactions()->updateExistingPivot(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    }
                }

                $disbursementVoucher = Voucher::organizationWide()
                    ->where('code', $reconciled->code)
                    ->first();
                if ($disbursementVoucher) {
                    if (! $disbursementVoucher->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $disbursementVoucher->bankTransactions()->attach(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    } elseif ($disbursementVoucher->bankTransactions()->where('bank_transaction_id', $bankTransaction->id)->exists()) {
                        $disbursementVoucher->bankTransactions()->updateExistingPivot(
                            $bankTransaction,
                            [
                                'outstanding_amount' => $reconciled->outstanding_balance,
                                'allocated_amount' => $reconciled->allocated_amount,
                            ]
                        );
                    }
                }
            }
            // Outflow Models End
        }
        $bankTransaction->recon_status = 'reconciled';
        $bankTransaction->save();

        return redirect()
            ->back()
            // ->route(userside() . '.bank-transactions.index')
            ->withSuccess('Bank Transaction has been successfully reconciled!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'importFile' => 'required|file|mimes:xlsx,xls|max:30720', // 30 MB
            'bank_account_id' => 'required',
        ]);
        $file = $request->file('importFile')->storePublicly('imports/temp', 'local_public');

        $organization = auser()->organization;
        $bank_account_id = decrypt($request->bank_account_id);
        $creator = auser()->id;
        ProcessImport::dispatch(new BankTransactionImport($bank_account_id, $organization->id, $creator), $file, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_import');

        return redirect()->back()->withInfo('Your Import has begun and will be processed in background.');
    }

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);

        // Redundant but don't remove somehow startDate and endDate is not pass along in the Request
        if ($request->has('daterange')) {
            $ranges = explode(' - ', $request->daterange);
            $startDate = Carbon::createFromFormat('m/d/Y', $ranges[0])->startOfDay();
            $endDate = Carbon::createFromFormat('m/d/Y', $ranges[1])->endOfDay();

            $request->merge([
                'startDate' => $startDate,
                'endDate' => $endDate,
            ]);
        }
        // Not included in request, using session
        $bank_account_id = session('bank_account_id');

        $organization = auser()->organization;

        // Filter Entries
        $search = $request->get('search', '');
        $startDate = $request->get('startDate', '');
        $endDate = $request->get('endDate', '');
        $transaction_type = $request->get('transaction_type', '');
        $trans_amt_max = $request->get('trans-amt-max', '');
        $trans_amt_min = $request->get('trans-amt-min', '');
        $recon_status = $request->get('recon_status', '');
        $with_remarks = $request->get('with_remarks', '');
        $with_sourceDoc = $request->get('with_sourceDoc', '');

        $exportClass = new BankTransactionExport(
            $bank_account_id,
            $organization->id,
            $search,
            $transaction_type,
            $startDate,
            $endDate,
            $trans_amt_max,
            $trans_amt_min,
            $recon_status,
            $with_remarks,
            $with_sourceDoc,
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()->back()->withInfo('Your Export has begun and will processed in background.');
    }
}
