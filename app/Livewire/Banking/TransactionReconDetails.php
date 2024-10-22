<?php

namespace App\Livewire\Banking;

use App\Models\Banking\BankTransaction;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use Illuminate\Pagination\LengthAwarePaginator;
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

    public $searchTransactions;

    public $selectedReconcileds;

    public $mergedTransactions;

    public $mergeMatchTransactions;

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
    }

    public function setCipher($cipher)
    {
        $this->cipher = $cipher;
        $this->state = 'readonly';
        $this->selectedReconcileds = collect();
    }

    public function editMode()
    {
        $this->state = 'edit';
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
    
        // If the key exists, remove the item by key
        if ($key !== false) {
            $this->selectedReconcileds->forget($key);
        }
    
    }

    public function selectReconcile($code)
    {
        $selected = $this->mergedTransactions->where('code', $code)->first();
        if ($selected){
            $this->selectedReconcileds->push($selected);
        }
        
        //From Match entries
        $selectedMatch = $this->mergeMatchTransactions->where('code', $code)->first();
        if ($selectedMatch){
            
            $this->selectedReconcileds->push($selectedMatch);
        }
    }

    public function confirmReconciliation()
    {
        // Validate if the amount is not equal to zero
        if ($this->amount != 0) {
            $this->dispatch('show-mismatch-modal');
        } else {
            $this->dispatch('show-confirm-modal');
        }
    }

    public function render()
    {
        $reconcileds = collect();
        $transactions = collect();

        // Inflow Models
        $invoices = collect();
        $otherInflows = collect();

        //Outflow Models 
        $paymentRequests = collect();
        $budgetAllocations = collect();

        if ($this->cipher) {
            try {
                $decipher = decrypt($this->cipher);
                $this->bank_transaction = BankTransaction::where('code', $decipher)
                    ->with(['paymentRequests', 'budgetAllocations', 'invoices', 'otherInflows'])
                    ->first();

                if ($this->bank_transaction) {
                    // Merge the related models into a single collection
                    $reconcileds = $reconcileds
                        ->merge($this->bank_transaction->paymentRequests)
                        ->merge($this->bank_transaction->budgetAllocations)
                        ->merge($this->bank_transaction->invoices)
                        ->merge($this->bank_transaction->otherInflows)
                        ->map(function($transaction) {
                            return [
                                'code' => $transaction->getCode(),
                                'amount' => $transaction->getAmount(),
                                'details' => $transaction->getDetails(),
                            ];
                        });
                }
                if ($this->bank_transaction && $this->state == 'readonly') {
                    $this->selectedReconcileds = $this->selectedReconcileds
                        ->merge($reconcileds);
                }

                if ($this->bank_transaction && $this->state == 'edit') {

                    // Inflow Models Start
                    if ($this->bank_transaction->deposit > 0) {
                        $this->amount = $this->bank_transaction->deposit;

                        $balance = $this->bank_transaction->deposit;
                        $invoices = Invoice::
                            search($this->searchTransactions)
                            ->organizationWide()
                            ->where(function ($query) {
                                $query->doesntHave('bankTransactions') // Exclude those that have bank transactions
                                    ->orWhereHas('bankTransactions', function ($subQuery) {
                                        // Include if related to the current bank transaction
                                        $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                                    });
                            })
                            ->where(function ($query) use ($balance) {
                                $query->where('total', '<=', $balance);
                                
                                $query->orWhere(function ($q) use ($balance) {
                                    $q->whereNotNull('tax_code_id')
                                        ->where('total_lewt', '<=', $balance);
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
                            ->get();
                        $otherInflows = OtherInflow::organizationWide()
                            ->search($this->searchTransactions)
                            ->where(function ($query) {
                                $query->doesntHave('bankTransactions') // Exclude those that have bank transactions
                                    ->orWhereHas('bankTransactions', function ($subQuery) {
                                        // Include if related to the current bank transaction
                                        $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                                    });
                            })
                            // ->doesntHave('bankTransactions')
                            ->where('total_expected_amt', '<=', $this->bank_transaction->deposit)
                            ->where('status', 'received')
                            ->get();
                    }
                    
                    // Inflow Models End

                    // Outflow Models Start
                    if ($this->bank_transaction->withdrawal > 0) {
                        $this->amount = $this->bank_transaction->withdrawal;
                        $paymentRequests = PaymentRequest::organizationWide()
                            ->search($this->searchTransactions)
                            ->where(function ($query) {
                                $query->doesntHave('bankTransactions') // Exclude those that have bank transactions
                                    ->orWhereHas('bankTransactions', function ($subQuery) {
                                        // Include if related to the current bank transaction
                                        $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                                    });
                            })
                            ->where('total_amt', '<=', $this->bank_transaction->withdrawal)
                            ->whereHas('statusFlags', function ($q) {
                                $q->whereIn('name', ['Approved', 'Closed'])
                                    ->where('id', function ($q) {
                                        $q->selectRaw('MAX(id)')
                                            ->from('status_flags')
                                            ->whereColumn('flaggable_id', 'payment_requests.id')
                                            ->where('status_flags.flaggable_type', 'App\Models\Outflows\PaymentRequest');
                                    });
                            })->get();
                        $budgetAllocations = BudgetAllocation::organizationWide()
                            ->search($this->searchTransactions)
                            ->where(function ($query) {
                                $query->doesntHave('bankTransactions') // Exclude those that have bank transactions
                                    ->orWhereHas('bankTransactions', function ($subQuery) {
                                        // Include if related to the current bank transaction
                                        $subQuery->where('bank_transactions.id', $this->bank_transaction->id);
                                    });
                            })
                            ->where('total_amt', '<=', $this->bank_transaction->withdrawal)
                            ->whereIn('status', ['processed'])
                            ->get();
                    }
                    // Outflow Models End

                    //Merge all data here
                    $this->mergedTransactions = $transactions
                        ->merge($invoices)
                        ->merge($otherInflows)
                        ->merge($paymentRequests)
                        ->merge($budgetAllocations)
                        ->map(function($transaction) {
                            return [
                                'code' => $transaction->getCode(),
                                'amount' => $transaction->getAmount(),
                                'details' => $transaction->getDetails(),
                            ];
                        })
                        ->reject(function($transaction) {
                            return $this->selectedReconcileds->contains('code', $transaction['code']);
                        })
                        ->reject(function($transaction){
                            return $transaction['amount'] == $this->bank_transaction->deposit || $transaction['amount'] == $this->bank_transaction->withdrawal;
                        })
                        ->sortByDesc('amount');

                    // All the Equal Match data here
                    $this->mergeMatchTransactions = $transactions
                        ->merge($invoices)
                        ->merge($otherInflows)
                        ->merge($paymentRequests)
                        ->merge($budgetAllocations)
                        ->map(function($transaction) {
                            return [
                                'code' => $transaction->getCode(),
                                'amount' => $transaction->getAmount(),
                                'details' => $transaction->getDetails(),
                            ];
                        })
                        ->reject(function($transaction) {
                            return $this->selectedReconcileds->contains('code', $transaction['code']);
                        })
                        ->reject(function($transaction){
                            return $transaction['amount'] < $this->bank_transaction->deposit || $transaction['amount'] < $this->bank_transaction->withdrawal;
                        })
                        ->sortByDesc('amount');
                    $this->amount -= $this->selectedReconcileds->sum('amount');
                }
            }
            catch (\Exception $e) {
                // Handle decryption failure or any other errors gracefully
                $this->bank_transaction = null;
            }
        }

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10; // Number of items per page

        // Slice the collection to get the items for the current page
        $currentItems = $this->mergedTransactions->slice(($currentPage - 1) * $perPage, $perPage)->all();

        // Create the paginator
        $transactions = new LengthAwarePaginator(
            $currentItems,
            $this->mergedTransactions->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        // 2nd paginator
        $currentMatchItems = $this->mergeMatchTransactions->slice(($currentPage - 1) * $perPage, $perPage)->all();
        $matchTransactions = new LengthAwarePaginator(
            $currentMatchItems,
            $this->mergeMatchTransactions->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        return view(
            'livewire.banking.transaction-recon-details',
            [
                'reconcileds' => $reconcileds,
                'transactions' => $transactions,
                'matchTransactions' => $matchTransactions
            ]
        );
    }
}
