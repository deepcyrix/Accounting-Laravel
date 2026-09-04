<?php

namespace App\Livewire\Banking;

use App\Helpers\CollectionHelper;
use App\Models\Banking\BankTransaction;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class TransactionReconDetails extends Component
{

    use WithPagination;
    use WithoutUrlPagination;

    public $bankAcct;
    public $cipher;

    public $state; //Edit or Read mode

    public $status;

    public $bank_transaction;

    public $reconcileds;

    public $searchTransactions;

    public $searchMatchTransactions;

    public $searchPartialTransactions;

    public $selectedReconcileds;

    public $mergedTransactions;

    public $mergeMatchTransactions;

    public $partialTransactions;

    public $amount;

    protected $listeners = [
        'setCipher',
        'editMode' => 'editMode',
        'readMode' => 'readMode',
        'confirmReconciliation' => 'confirmReconciliation',
    ];

    public function mount($bankAcct)
    {
        $this->bankAcct = $bankAcct;
        $this->state = 'readonly';
        $this->selectedReconcileds = collect();
        $this->mergedTransactions = collect();
        $this->mergeMatchTransactions = collect();
        $this->partialTransactions = collect();
        $this->reconcileds = collect();
    }

    protected function setForAllocationAmount()
    {
        if ($this->bank_transaction) {
            if ($this->bank_transaction->deposit > 0) {
                $this->amount = $this->bank_transaction->deposit;
            } elseif ($this->bank_transaction->withdrawal > 0) {
                $this->amount = $this->bank_transaction->withdrawal;
            } else {
                $this->amount = 0;
            }
        }
    }

    public function setCipher($cipher)
    {
        $this->cipher = $cipher;
        $this->state = 'readonly';
        $this->selectedReconcileds = collect();
        $this->reconcileds = collect();

        $decipher = decrypt($this->cipher);
        $this->bank_transaction = BankTransaction::where('code', $decipher)
            ->with([
                'paymentRequests.bankTransactions',
                'paymentRequests.cashVouchers.latestStatus',
                'paymentRequests.checkVouchers.latestStatus',
                'paymentRequests.pettyCashVouchers.latestStatus',
                'paymentRequests.telexVouchers.latestStatus',
                'paymentRequests.disbursementVouchers.latestStatus',
                'budgetAllocations.bankTransactions',
                'invoices.bankTransactions',
                'acknowledgementReceipts',
                'acknowledgementReceipts.histories',
                'acknowledgementReceipts.bankTransactions',
                'otherInflows.bankTransactions',
                'cashVouchers.bankTransactions',
                'checkVouchers.bankTransactions',
                'telexVouchers.bankTransactions',
                'disbursementVouchers.bankTransactions',
            ])
            ->first();
        $this->setForAllocationAmount();
        if ($this->bank_transaction) {
            // Merge the related models into a single collection
            $this->reconcileds = $this->reconcileds
                ->merge($this->bank_transaction->paymentRequests)
                ->merge($this->bank_transaction->budgetAllocations)
                ->merge($this->bank_transaction->cashVouchers)
                ->merge($this->bank_transaction->checkVouchers)
                ->merge($this->bank_transaction->telexVouchers)
                ->merge($this->bank_transaction->disbursementVouchers)
                ->merge($this->bank_transaction->invoices)
                ->merge($this->bank_transaction->acknowledgementReceipts)
                ->merge($this->bank_transaction->otherInflows)
                ->map(function($transaction) {
                    $pivot = $transaction->bankTransactions->where('code', $this->bank_transaction->code)->first();

                    $totalAllocatedAmount = $transaction->bankTransactions->sum(function ($value){
                        return $value->pivot->allocated_amount;
                    });

                    $partialAllocatedAmount = $totalAllocatedAmount;
                    $outstandingBalance = $transaction->getAmount() - $partialAllocatedAmount;

                    if ($transaction instanceof(\App\Models\Inflows\AcknowledgementReceipt::class)) {
                        if ($transaction->histories?->count() > 0) {
                            return false;
                        }
                    }

                    if ($transaction->paymentRequests?->count() > 0) {
                        return false;
                    }

                    return [
                        'code' => $transaction->getCode(),
                        'amount' => $transaction->getAmount(),
                        'details' => $transaction->getDetails(),
                        'allocated_amount' => $pivot->pivot->allocated_amount,
                        // 'outstanding_balance' => $pivot->pivot->outstanding_amount,
                        'outstanding_balance' => $outstandingBalance,
                        'bank_transactions' => $transaction->relationLoaded('bankTransactions')
                            ? $transaction->bankTransactions->toArray()
                            : [],
                        'acknowledgement_receipts' => $transaction->getAcknowledgementReceipts(),
                        'vouchers' => $transaction->getVouchers(),
                    ];
                })
                ->reject(function($transaction) {
                    return $transaction === false;
                });
        }
        if ($this->bank_transaction && $this->state == 'readonly') {
            $this->selectedReconcileds = $this->selectedReconcileds
                ->merge($this->reconcileds);
        }
        $this->amount -= $this->selectedReconcileds->sum('amount');
        if ($this->amount < 0) {
            $this->amount = 0;
        }
    }

    public function editMode()
    {
        $this->state = 'edit';
        $this->setForAllocationAmount();
        $this->amount -= $this->selectedReconcileds->sum('amount');
        if ($this->amount < 0) {
            $this->amount = 0;
        }
    }

    public function readMode()
    {
        $this->state = 'readonly';
        $this->selectedReconcileds = collect();
    }

    public function removeReconcile($code)
    {
        $key = $this->selectedReconcileds->search(function($item) use ($code) {
            return $item['code'] === $code;
        });
        $item = $this->selectedReconcileds->keyBy('code')->first(function ($item, $key) use ($code) {
            return $item['code'] === $code;
        });

        // If the key exists, remove the item by key
        if ($key !== false) {
            $this->selectedReconcileds->forget($key);
            $this->reallocateAmounts($item['allocated_amount']);
        }
    }

    public function reallocateAmounts($allocatedAmount = 0)
    {
        // Only reallocate the amount removed instead of summing all allocated amounts
        $remainingAmount = $allocatedAmount;
        $this->amount += $allocatedAmount + $this->selectedReconcileds->sum('allocated_amount');
        $reallocatedAmounts = [];

        foreach ($this->selectedReconcileds as $reconciled) {
            $currentAllocatedAmount = $reconciled['allocated_amount'];
            $totalAllocatedAmount = collect($reconciled['bank_transactions'])
                ->sum(function ($transaction) {
                    return $transaction['pivot']['allocated_amount'];
                });
            // Preserve the existing allocated amount if it meets or exceeds requirements
            if ($remainingAmount > 0 && $reconciled['outstanding_balance'] > 0) {
                $additionalAmount = min($remainingAmount, $reconciled['outstanding_balance']);
                $currentAllocatedAmount += $additionalAmount;
                $remainingAmount -= $additionalAmount;
                $totalAllocatedAmount -= $currentAllocatedAmount;
            }

            // Update outstanding balance and allocated amount
            $reconciled['allocated_amount'] = $currentAllocatedAmount;
            $reconciled['outstanding_balance'] = $reconciled['amount'] - $totalAllocatedAmount;

            $reallocatedAmounts[] = $reconciled;

            // If no remaining amount needs to be allocated, break out of the loop
            if ($remainingAmount <= 0) {
                break;
            }
        }

        $this->selectedReconcileds = collect($reallocatedAmounts);
        $this->amount -= $this->selectedReconcileds->sum('allocated_amount');

        // Ensure that the remaining amount is zero or positive
        if ($this->amount < 0) {
            $this->amount = 0;
        }
    }


    public function selectReconcile($code)
    {
        $selected = $this->mergedTransactions
            ->where('code', $code)
            ->first();

        if ($selected){
            $allocatedAmount = min(floatval($selected['amount']), $this->amount);
            $outstandingBalance = floatval($selected['amount']) - $allocatedAmount;
            $computation = [
                'outstanding_balance' => $outstandingBalance,
                'allocated_amount' => $allocatedAmount,
            ];
            $merge = array_merge($selected, $computation);
            $this->selectedReconcileds->push($merge);
            $this->amount -= $allocatedAmount;
            if ($this->amount < 0) {
                $this->amount = 0;
            }
        }

        //From Match entries
        $selectedMatch = $this->mergeMatchTransactions->where('code', $code)->first();
        if ($selectedMatch){
            $allocatedAmount = min(floatval($selectedMatch['amount']), $this->amount);
            $outstandingBalance = floatval($selectedMatch['amount']) - $allocatedAmount;
            $computation = [
                'outstanding_balance' => $outstandingBalance,
                'allocated_amount' => $allocatedAmount,
            ];
            $selectedMerge = array_merge($selectedMatch, $computation);
            $this->selectedReconcileds->push($selectedMerge);
            $this->amount -= $allocatedAmount;
            if ($this->amount < 0) {
                $this->amount = 0;
            }
        }

        $selectedPartial = $this->partialTransactions->where('code', $code)->first();
        if ($selectedPartial){
            $totalAllocatedAmount = collect($selectedPartial['bank_transactions'])
                ->sum(function ($transaction) {
                    if ($transaction['id'] != $this->bank_transaction->id) {
                        return $transaction['pivot']['allocated_amount'];
                    }
                    return 0;
                });
            $partialAmount = floatval($selectedPartial['amount']) - $totalAllocatedAmount;
            $allocatedAmount = min(floatval($partialAmount), $this->amount);
            $partialAllocatedAmount = $allocatedAmount + $totalAllocatedAmount;

            $outstandingBalance = floatval($selectedPartial['amount']) - $partialAllocatedAmount;
            $computation = [
                'outstanding_balance' => $outstandingBalance,
                'allocated_amount' => $allocatedAmount,
            ];
            $selectedMerge = array_merge($selectedPartial, $computation);
            $this->selectedReconcileds->push($selectedMerge);
            $this->amount = round($this->amount, 2) - round($allocatedAmount, 2);
            // $this->amount -= $allocatedAmount;
            if ($this->amount < 0) {
                $this->amount = 0;
            }
        }
    }

    public function confirmUnreconciliation($url, $datas)
    {
        $this->dispatch('show-unrecon-modal', params: ['url' => $url, 'datas' => $datas]);
    }

    public function confirmReconciliation($url, $datas)
    {
        $hasZeroAllocatedAmount = false;

        foreach ($datas as $data) {
            if (floatval($data['allocated_amount']) == 0) {
                $hasZeroAllocatedAmount = true;
                break;
            }
        }

        // Validate if the amount is not equal to zero
        if ($this->amount != 0) {
            $this->dispatch('show-mismatch-modal');
        } else if ($hasZeroAllocatedAmount) {
            $this->dispatch('show-mismatch-modal');
        } else {
            $this->dispatch('show-confirm-modal',  params: ['url' => $url, 'datas' => $datas]);
        }
    }

    // Update Event Listener START
    public function updatedSearchTransactions()
    {
        $this->resetPage();
    }
    public function updatedSearchMatchTransactions()
    {
        $this->resetPage();
    }
    public function updatedSearchPartialTransactions()
    {
        $this->resetPage();
    }
    // Update Event Listener END

    public function render()
    {
        // $reconcileds = collect();
        $transactions = collect();


        if ($this->cipher) {
            try {

                if ($this->bank_transaction && $this->state == 'edit') {

                    //Merge all data here
                    $this->mergedTransactions =
                        $transactions
                        ->merge($this->invoiceNoBanksQuery($this->searchTransactions))
                        ->merge($this->acknowledgementReceiptNoBanksQuery($this->searchTransactions))
                        ->merge($this->otherInflowNoBanksQuery($this->searchTransactions))
                        ->merge($this->paymentRequestNoBanksQuery($this->searchTransactions))
                        ->merge($this->cashVoucherNoBanksQuery($this->searchTransactions))
                        ->merge($this->checkVoucherNoBanksQuery($this->searchTransactions))
                        ->merge($this->telexVoucherNoBanksQuery($this->searchTransactions))
                        ->merge($this->disbursementVoucherNoBanksQuery($this->searchTransactions))
                        ->merge($this->budgetAllocationNoBanksQuery($this->searchTransactions))
                        ->map(function($transaction) {
                            return [
                                'code' => $transaction->getCode(),
                                'amount' => $transaction->getAmount(),
                                'details' => $transaction->getDetails(),
                                'bank_transactions' => $transaction->relationLoaded('bankTransactions')
                                    ? $transaction->bankTransactions->toArray()
                                    : [],
                                'acknowledgement_receipts' => $transaction->getAcknowledgementReceipts(),
                                'vouchers' => $transaction->getVouchers(),
                            ];
                        })
                        ->reject(function($transaction) {
                            return $this->selectedReconcileds->contains('code', $transaction['code']);
                        })
                        ->reject(function($transaction){
                            return $transaction['amount'] == floatval($this->bank_transaction->deposit) || $transaction['amount'] == floatval($this->bank_transaction->withdrawal);
                        })
                        ->sortByDesc('amount');


                    // All the Equal Match data here
                    $this->mergeMatchTransactions =
                        $transactions
                        ->merge($this->invoiceNoBanksQuery($this->searchMatchTransactions))
                        ->merge($this->acknowledgementReceiptNoBanksQuery($this->searchMatchTransactions))
                        ->merge($this->otherInflowNoBanksQuery($this->searchMatchTransactions))
                        ->merge($this->paymentRequestNoBanksQuery($this->searchMatchTransactions))
                        ->merge($this->cashVoucherNoBanksQuery($this->searchMatchTransactions))
                        ->merge($this->checkVoucherNoBanksQuery($this->searchMatchTransactions))
                        ->merge($this->telexVoucherNoBanksQuery($this->searchMatchTransactions))
                        ->merge($this->disbursementVoucherNoBanksQuery($this->searchMatchTransactions))
                        ->merge($this->budgetAllocationNoBanksQuery($this->searchMatchTransactions))
                        ->map(function($transaction) {
                            return [
                                'code' => $transaction->getCode(),
                                'amount' => $transaction->getAmount(),
                                'details' => $transaction->getDetails(),
                                'bank_transactions' => $transaction->relationLoaded('bankTransactions')
                                    ? $transaction->bankTransactions->toArray()
                                    : [],
                                'acknowledgement_receipts' => $transaction->getAcknowledgementReceipts(),
                                'vouchers' => $transaction->getVouchers(),
                            ];
                        })
                        ->reject(function($transaction) {
                            return $this->selectedReconcileds->contains('code', $transaction['code']);
                        })
                        ->reject(function($transaction) {
                            // Reject transactions where the amount is not equal to the deposit or withdrawal amount
                            return $transaction['amount'] !== floatval($this->bank_transaction->deposit)
                                && $transaction['amount'] !== floatval($this->bank_transaction->withdrawal);
                        })
                        ->sortByDesc('amount');

                    $this->partialTransactions = $transactions
                        ->merge($this->invoiceQuery($this->searchPartialTransactions))
                        ->merge($this->acknowledgementReceiptQuery($this->searchPartialTransactions))
                        ->merge($this->otherInflowQuery($this->searchPartialTransactions))
                        ->merge($this->paymentRequestQuery($this->searchPartialTransactions))
                        ->merge($this->cashVoucherQuery($this->searchPartialTransactions))
                        ->merge($this->checkVoucherQuery($this->searchPartialTransactions))
                        ->merge($this->telexVoucherQuery($this->searchPartialTransactions))
                        ->merge($this->disbursementVoucherQuery($this->searchPartialTransactions))
                        ->merge($this->budgetAllocationQuery($this->searchPartialTransactions))
                        ->map(function($transaction) {
                            return [
                                'code' => $transaction->getCode(),
                                'amount' => $transaction->getAmount(),
                                'details' => $transaction->getDetails(),
                                'bank_transactions' => $transaction->relationLoaded('bankTransactions')
                                    ? $transaction->bankTransactions->toArray()
                                    : [],
                                'acknowledgement_receipts' => $transaction->getAcknowledgementReceipts(),
                                'vouchers' => $transaction->getVouchers(),
                            ];
                        })
                        ->reject(function($transaction) {
                            return $this->selectedReconcileds->contains('code', $transaction['code']);
                        })
                        ->sortByDesc('amount');
                }
            }
            catch (\Exception $e) {
                // Handle decryption failure or any other errors gracefully
                $this->bank_transaction = null;
            }
        }

        $pageSize = 10;
        // First paginator (for $transactions)
        $transactions = CollectionHelper::paginate($this->mergedTransactions, $pageSize, 'transactionsPage');

        // Second paginator (for $matchTransactions)
        $matchTransactions = CollectionHelper::paginate($this->mergeMatchTransactions, $pageSize, 'matchTransactionsPage');


        // third paginator (for $partialReconTransactions)
        $partialReconTransactions = CollectionHelper::paginate($this->partialTransactions, $pageSize, 'partialTransactionsPage');

        return view(
            'livewire.banking.transaction-recon-details',
            [
                'reconcileds' => $this->reconcileds,
                'transactions' => $transactions,
                'matchTransactions' => $matchTransactions,
                'partialReconTransactions' => $partialReconTransactions,
            ]
        );
    }


    protected function invoiceNoBanksQuery($search)
    {
        if ($this->bank_transaction->deposit > 0) {
            return
                Invoice::
                    organizationWide()
                    ->with(['customer', 'project', 'histories.acknowledgementReceipts.project'])
                    ->search($search)
                    ->where(function ($query) {
                        $query->doesntHave('bankTransactions');
                    })
                    // Filtering less than the bank transaction
                    // ->where(function ($query) use ($balance) {
                    //     $query->where('total', '<=', $balance);

                    //     $query->orWhere(function ($q) use ($balance) {
                    //         $q->whereNotNull('tax_code_id')
                    //             ->where('total_lewt', '<=', $balance);
                    //     });
                    // })
                    ->whereHas('statusFlags', function ($q) {
                        $q->whereIn('name', ['Fully collected', 'Tax certificate on-hand'])
                            ->where('id', function ($q) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                            });
                    })
                    ->get();
        }
        else {
            return collect();
        }
    }

    protected function acknowledgementReceiptNoBanksQuery($search)
    {
        if ($this->bank_transaction->deposit > 0) {
            return
                AcknowledgementReceipt::
                    organizationWide()
                    ->with('project')
                    ->search($search)
                    ->where(function($query){
                        $query->doesntHave('bankTransactions');
                        $query->doesntHave('histories');
                    })
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Received');
                    })
                    ->get();
        }
        else {
            return collect();
        }
    }

    protected function otherInflowNoBanksQuery($search)
    {
        if ($this->bank_transaction->deposit > 0) {
            return
                OtherInflow::organizationWide()
                    ->with(['customer','project'])
                    ->search($search)
                    ->where(function ($query) {
                        $query->doesntHave('bankTransactions');
                    })
                    // Filtering less than the bank transaction
                    // ->where('total_expected_amt', '<=', $this->bank_transaction->deposit)
                    // ->where('status', 'received')
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    })
                    ->get();
        }
        else {
            return collect();
        }
    }

    protected function paymentRequestNoBanksQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                PaymentRequest::organizationWide()
                    ->with(['payee','project'])
                    ->with([
                        'checkVouchers.latestStatus',
                        'cashVouchers.latestStatus',
                        'pettyCashVouchers.latestStatus',
                        'telexVouchers.latestStatus',
                        'disbursementVouchers.latestStatus',
                    ])
                    ->search($search)
                    ->where(function ($query) {
                        $query->doesntHave('bankTransactions');
                    })
                    // ->with(['checkVouchers', 'cashVouchers', 'telexVouchers','disburmentVouchers'])
                    // Filtering less than the bank transaction
                    // ->where('total_amt', '<=', $this->bank_transaction->withdrawal)
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['Approved', 'Closed']);
                    })
                    ->get();
        }
        else {
            return collect();
        }
    }

    protected function cashVoucherNoBanksQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                CashVoucher::organizationWide()
                    ->with(['payee'])
                    ->with('bankTransactions')
                    ->search($search)
                    ->where(function($query){
                        $query->doesntHave('bankTransactions');
                        $query->doesntHave('paymentRequests');
                    })
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['uploaded', 'approved']);
                    })
                    ->get();
                    ;
        }
        else {
            return collect();
        }
    }

    protected function checkVoucherNoBanksQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                CheckVoucher::organizationWide()
                    ->with(['payee', 'bankTransactions'])
                    ->search($search)
                    ->where(function($query){
                        $query->doesntHave('bankTransactions');
                        $query->doesntHave('paymentRequests');
                    })
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['uploaded', 'approved']);
                    })
                    ->get();
                    ;
        }
        else {
            return collect();
        }
    }

    protected function telexVoucherNoBanksQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                TelexVoucher::organizationWide()
                    ->with(['payee', 'bankTransactions'])
                    ->search($search)
                    ->where(function($query){
                        $query->doesntHave('bankTransactions');
                        $query->doesntHave('paymentRequests');
                    })
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['uploaded', 'approved']);
                    })
                    ->get();
                    ;
        }
        else {
            return collect();
        }
    }

    protected function disbursementVoucherNoBanksQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                Voucher::organizationWide()
                    ->with(['payee', 'bankTransactions'])
                    ->search($search)
                    ->where(function($query){
                        $query->doesntHave('bankTransactions');
                        $query->doesntHave('paymentRequests');
                    })
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['uploaded', 'approved']);
                    })
                    ->get();
                    ;
        }
        else {
            return collect();
        }
    }

    protected function budgetAllocationNoBanksQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                BudgetAllocation::organizationWide()
                    ->with(['payee','project'])
                    ->search($search)
                    ->where(function ($query) {
                        $query->doesntHave('bankTransactions');
                    })
                    // Filtering less than the bank transaction
                    // ->where('total_amt', '<=', $this->bank_transaction->withdrawal)
                    ->whereDoesntHave('paymentRequests')
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    })
                    ->get();
        }
        else {
            return collect();
        }
    }

    protected function invoiceQuery($search)
    {
        if ($this->bank_transaction->deposit > 0) {
            return
                Invoice::
                    organizationWide()
                    ->with(['customer','project'])
                    ->search($search)
                    ->with('bankTransactions')
                    ->where(function ($query) {
                        $query->whereHas('bankTransactions')
                            ->orWhereHas('bankTransactions', function ($subQuery) {
                                $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                            });
                    })
                    ->whereHas('statusFlags', function ($q) {
                        $q->whereIn('name', ['Fully collected', 'Tax certificate on-hand'])
                            ->where('id', function ($q) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                            });
                    })
                    ->get()
                    ->filter(function($query){
                        return $query->bankTransactions->sum('pivot.allocated_amount') !== floatval($query->getAmount());
                    });
        }
        else {
            return collect();
        }
    }

    protected function acknowledgementReceiptQuery($search)
    {
        if ($this->bank_transaction->deposit > 0) {
            return
                AcknowledgementReceipt::organizationWide()
                    ->with(['project', 'bankTransactions'])
                    ->search($search)
                    ->where(function($query){
                        $query->doesntHave('histories');
                    })
                    ->with('bankTransactions')
                    ->where(function ($query) {
                        $query->whereHas('bankTransactions')
                            ->orWhereHas('bankTransactions', function ($subQuery) {
                                $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                            });
                    })
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Received');
                    })
                    ->get()
                    ->filter(function($query){
                        return $query->bankTransactions->sum('pivot.allocated_amount') !== floatval($query->getAmount());
                    });
        }
        else {
            return collect();
        }
    }

    protected function otherInflowQuery($search)
    {
        if ($this->bank_transaction->deposit > 0) {
            return
                OtherInflow::organizationWide()
                    ->with(['customer','project'])
                    ->search($search)
                    ->with('bankTransactions')
                    ->where(function ($query) {
                        $query->whereHas('bankTransactions')
                            ->orWhereHas('bankTransactions', function ($subQuery) {
                                $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                            });
                    })
                    // Filtering less than the bank transaction
                    // ->where('total_expected_amt', '<=', $this->bank_transaction->deposit)
                    // ->where('status', 'received')
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    })
                    ->get()
                    ->filter(function($query){
                        return $query->bankTransactions->sum('pivot.allocated_amount') !== floatval($query->getAmount());
                    });
        }
        else {
            return collect();
        }
    }

    protected function paymentRequestQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                PaymentRequest::organizationWide()
                    ->with(['payee','project'])
                    ->search($search)
                    ->with('bankTransactions')
                    ->where(function ($query) {
                        $query->whereHas('bankTransactions')
                            ->orWhereHas('bankTransactions', function ($subQuery) {
                                $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                            });
                    })
                    // Filtering less than the bank transaction
                    // ->where('total_amt', '<=', $this->bank_transaction->withdrawal)
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['Approved', 'Closed']);
                    })
                    ->get()
                    ->filter(function($query){
                        $bankTransactionIds = $query->bankTransactions->pluck('id')->toArray();

                        $isCurrentBankTransaction = in_array($this->bank_transaction->id, $bankTransactionIds);

                        if ($isCurrentBankTransaction){
                            return true;
                        }
                        return $query->bankTransactions->sum('pivot.allocated_amount') !== floatval($query->getAmount());
                    });
        }
        else {
            return collect();
        }
    }

    protected function budgetAllocationQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                BudgetAllocation::organizationWide()
                    ->with(['payee','project'])
                    ->search($search)
                    ->with('bankTransactions')
                    ->where(function ($query) {
                        $query->whereHas('bankTransactions')
                            ->orWhereHas('bankTransactions', function ($subQuery) {
                                $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                            });
                    })
                    // Filtering less than the bank transaction
                    // ->where('total_amt', '<=', $this->bank_transaction->withdrawal)
                    ->whereDoesntHave('paymentRequests')
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Active');
                    })
                    ->get()
                    ->filter(function($query){
                        return $query->bankTransactions->sum('pivot.allocated_amount') !== floatval($query->getAmount());
                    });
        }
        else {
            return collect();
        }
    }

    protected function cashVoucherQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                CashVoucher::organizationWide()
                    ->with(['payee'])
                    ->search($search)
                    ->where(function($query){
                        $query->doesntHave('paymentRequests');
                    })
                    ->whereHas('bankTransactions')
                    ->whereHas('bankTransactions', function ($subQuery) {
                        // Include if related to the current bank transaction
                        $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                    })
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['uploaded', 'approved']);
                    })
                    ->get();
                    ;
        }
        else {
            return collect();
        }
    }

    protected function checkVoucherQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                CheckVoucher::organizationWide()
                    ->with(['payee', 'bankTransactions'])
                    ->search($search)
                    ->where(function($query){
                        $query->doesntHave('paymentRequests');
                    })
                    ->whereHas('bankTransactions')
                    ->whereHas('bankTransactions', function ($subQuery) {
                        // Include if related to the current bank transaction
                        $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                    })
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['uploaded', 'approved']);
                    })
                    ->get();
                    ;
        }
        else {
            return collect();
        }
    }

    protected function telexVoucherQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                TelexVoucher::organizationWide()
                    ->with(['payee', 'bankTransactions'])
                    ->search($search)
                    ->where(function($query){
                        $query->doesntHave('paymentRequests');
                    })
                    ->whereHas('bankTransactions')
                    ->whereHas('bankTransactions', function ($subQuery) {
                        // Include if related to the current bank transaction
                        $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                    })
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['uploaded', 'approved']);
                    })
                    ->get();
                    ;
        }
        else {
            return collect();
        }
    }

    protected function disbursementVoucherQuery($search)
    {
        if ($this->bank_transaction->withdrawal > 0) {
            return
                Voucher::organizationWide()
                    ->with(['payee', 'bankTransactions'])
                    ->search($search)
                    ->where(function($query){
                        $query->doesntHave('paymentRequests');
                    })
                    ->whereHas('bankTransactions')
                    ->whereHas('bankTransactions', function ($subQuery) {
                        // Include if related to the current bank transaction
                        $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                    })
                    ->whereHas('latestStatus', function ($query_status) {
                        $query_status->whereIn('name', ['uploaded', 'approved']);
                    })
                    ->get();
                    ;
        }
        else {
            return collect();
        }
    }
}
