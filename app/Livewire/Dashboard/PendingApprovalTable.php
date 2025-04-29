<?php

namespace App\Livewire\Dashboard;

use App\Helpers\CollectionHelper;
use Illuminate\Support\Facades\Route;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class PendingApprovalTable extends Component
{

    use WithPagination;
    use WithoutUrlPagination;

    protected $moduleSlug; // e.g. sales-invoices
    public $moduleTitlePlural; // e.g. Sales Invoices
    public $sortDirection = 'desc'; 

    protected function setModuleName($moduleTitlePlural)
    {
        $this->moduleTitlePlural = $moduleTitlePlural; // e.g. Sales Invoices
        $this->moduleSlug = strtolower(str_replace(' ', '-', $this->moduleTitlePlural)); // e.g. sales-invoices
    }

    public function updatedSortDirection()
    {
        $this->resetPage();  // Reset pagination when sorting changes
    }

    public function render()
    {

        $modules = [
            ['label' => 'Payment Requests', 'model' => \App\Models\Outflows\PaymentRequest::class, 'amount_column' => 'total_amt'],
            ['label' => 'Cash Vouchers', 'model' => \App\Models\Outflows\CashVoucher::class, 'amount_column' => 'total_amt'],
            ['label' => 'Check Vouchers', 'model' => \App\Models\Outflows\CheckVoucher::class, 'amount_column' => 'total_amt'],
            ['label' => 'Petty Cash Vouchers', 'model' => \App\Models\Outflows\PettyCashVoucher::class, 'amount_column' => 'total_amt'],
            ['label' => 'Telex Vouchers', 'model' => \App\Models\Outflows\TelexVoucher::class, 'amount_column' => 'total_amt'],
            ['label' => 'Vouchers', 'model' => \App\Models\Outflows\Voucher::class, 'amount_column' => 'total_amt'],
            ['label' => 'Debit Notes', 'model' => \App\Models\Inflows\DebitNote::class, 'amount_column' => 'total_amount'],
        ];
    
        $merged = collect();
    
        foreach ($modules as $module) {
            $label = $module['label'];
            $modelClass = $module['model'];
            $amount_column = $module['amount_column'];
    
            $this->setModuleName($label);
            if (!class_exists($modelClass)) continue;
    
            $listedStatus = $this->widgetListStatuses($label);
            $pendingStatus = array_key_first($listedStatus);
    
            $records = $modelClass::organizationWide()
                ->statusSort($pendingStatus, $listedStatus)
                ->orderBy('created_at', $this->sortDirection)  // Apply the sorting here
                ->get()
                ->map(function ($record) use ($label, $amount_column) {
                    return (object) [
                        'module' => $label,
                        'code' => $record->code ?? 'N/A',
                        'amount' => $record->$amount_column,
                        'created_at' => $record->created_at->format('M d Y'),
                        'url' => $this->getShowUrl($record) ?? '#',
                    ];
                });
    
            $merged = $merged->merge($records);
        }
    
        // Sort merged by created_at desc
        if ($this->sortDirection === 'desc') {
            $merged = $merged->sortByDesc('created_at')->values();
        } else {
            $merged = $merged->sortBy('created_at')->values();
        }

        $entries = CollectionHelper::paginate($merged, 5);

        return view('livewire.dashboard.pending-approval-table', [
            'entries' => $entries,
        ]);
    }

    private function getShowUrl($record)
    {
        $approvable = $record;

        $this->setModuleName(class_basename($record->approvable_type));

        // Default parameter is just the code
        $parameters = [encrypt($approvable->code)];

        // Special case for DebitNote
        if ($approvable instanceof \App\Models\Inflows\DebitNote) {
            // Assuming DebitNote has a relation to Invoice
            $invoice = $approvable->invoice;
            if ($invoice) {
                $parameters = [
                    encrypt($invoice->code),
                    encrypt($approvable->code),
                ];
            }
        }

        return $this->getReturnPath('show', parameters: $parameters);
    }

    private function getReturnPath($redirect, $isView = false, array $parameters = [], array $query = [])
    {
        $userside = userside();
        $moduleGroup = $this->moduleSlug;
        $routeName = "$userside.$moduleGroup.$redirect";
    
        if (Route::has($routeName)) {
            $path = route($routeName, $parameters, false); // relative path only
        } else {
            // Fallback if route doesn't exist
            return '#';
        }
    
        if (!empty($query)) {
            $queryString = http_build_query($query);
            return $path . '?' . $queryString;
        }
    
        return $path;
    }

    protected function widgetListStatuses($model)
    {
        switch ($model) {
            case 'Payment Requests':
                $statuses = [
                    'For Printing' => 'For Printing',
                    'Approved' => 'Approved',
                ];
                break;
            case 'Cash Vouchers':
                $statuses = [
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
            case 'Check Vouchers':
                $statuses = [
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
            case 'Petty Cash Vouchers':
                $statuses = [
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
            case 'Telex Vouchers':
                $statuses = [
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
            case 'Disbursement Vouchers':
                $statuses = [
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
            case 'Debit Notes':
                $statuses = [
                    'For Approval' => 'For Approval',
                    'Approve' => 'Approve',
                ];
                break;
            default:
                $statuses = [
                    'pending' => 'pending',
                    'approved' => 'approved',
                ];
                break;
        }
        
        return $statuses;
    }
}
