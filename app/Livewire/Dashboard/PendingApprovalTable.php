<?php

namespace App\Livewire\Dashboard;

use App\Helpers\CollectionHelper;
use App\Models\Core\Settings\ApprovalPolicy;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class PendingApprovalTable extends Component
{

    use WithPagination;
    use WithoutUrlPagination;

    public $sortDirection = 'desc';
    public $search = '';

    public $selectedModules;

    public $withAssignTrait;
    public $pendingType;

    public function mount(
        $selectedModules = [],
        $withAssignTrait = false,
        $pendingType = null
    )
    {
        $this->selectedModules = $selectedModules;
        $this->withAssignTrait = $withAssignTrait;
        $this->pendingType = $pendingType;
    }

    public function updatedSortDirection()
    {
        $this->resetPage();  // Reset pagination when sorting changes
    }

    public function render()
    {

        $modules = [
            // Outflows
            [
                'label' => 'Payment Requests',
                'slug'  => 'payment-requests',
                'model' => \App\Models\Outflows\PaymentRequest::class,
                'amount_column' => 'total_amt',
                'needed_date'   => 'req_payment_date',
            ],
            [
                'label' => 'Cash Advances',
                'slug'  => 'cash-advances',
                'model' => \App\Models\Outflows\CashAdvance::class,
                'amount_column' => 'budget_amt',
                'needed_date'   => 'request_date',
            ],
            [
                'label' => 'Project Cash Advances',
                'slug'  => 'project-cash-advances',
                'model' => \App\Models\Outflows\ProjectCashAdvance::class,
                'amount_column' => 'budget_amt',
                'needed_date'   => 'request_date',
            ],
            [
                'label' => 'Cash Vouchers',
                'slug'  => 'cash-vouchers',
                'model' => \App\Models\Outflows\CashVoucher::class,
                'amount_column' => 'total_amt',
                'needed_date'   => 'date',
            ],
            [
                'label' => 'Check Vouchers',
                'slug'  => 'check-vouchers',
                'model' => \App\Models\Outflows\CheckVoucher::class,
                'amount_column' => 'total_amt',
                'needed_date'   => 'date',
            ],
            [
                'label' => 'Petty Cash Vouchers',
                'slug'  => 'petty-cash-vouchers',
                'model' => \App\Models\Outflows\PettyCashVoucher::class,
                'amount_column' => 'total_amt',
                'needed_date'   => 'date',
            ],
            [
                'label' => 'Telex Vouchers',
                'slug'  => 'telex-vouchers',
                'model' => \App\Models\Outflows\TelexVoucher::class,
                'amount_column' => 'total_amt',
                'needed_date'   => 'date',
            ],
            [
                'label' => 'Disbursement Vouchers',
                'slug'  => 'vouchers',
                'model' => \App\Models\Outflows\Voucher::class,
                'amount_column' => 'total_amt',
                'needed_date'   => 'date',
            ],
            // Inflows

            [
                'label' => 'Sales Invoices',
                'slug'  => 'sales-invoices',
                'category' => 'sales',
                'model' => \App\Models\Inflows\Invoice::class,
                'amount_column' => 'total',
                'needed_date'   => 'due_date',
            ],
            [
                'label' => 'Service Invoices',
                'slug'  => 'service-invoices',
                'category' => 'service',
                'model' => \App\Models\Inflows\Invoice::class,
                'amount_column' => 'total',
                'needed_date'   => 'due_date',
            ],
            [
                'label' => 'Progress Billing',
                'slug'  => 'progress-billing-invoices',
                'category' => 'progress-billing',
                'model' => \App\Models\Inflows\Invoice::class,
                'amount_column' => 'total',
                'needed_date'   => 'due_date',
            ],
            [
                'label' => 'Debit Notes',
                'slug'  => 'debit-notes',
                'model' => \App\Models\Inflows\DebitNote::class,
                'amount_column' => 'total_amount',
                'needed_date'   => 'date',
            ],
        ];

        $selectedModules = collect($this->selectedModules)->values()->all();
        $permission = $this->pendingType == 'reviewer' ? 'review' : 'approver';

        $modules = array_filter($modules, function ($module) use($permission, $selectedModules) {
            return
                auser()->can("{$permission} {$module['slug']}")
                && in_array($module['slug'], $selectedModules, true);
        });

        $merged = collect();

        foreach ($modules as $module) {
            $label = $module['label'];
            $modelClass = $module['model'];
            $moduleSlug   = $module['slug'];
            $amount_column = $module['amount_column'];
            $needed_date = $module['needed_date'];
            $category = isset($module['category']) ? $module['category'] : null;

            if (!class_exists($modelClass)) continue;

            $listedStatus = $this->widgetListStatuses($label);
            $keys = array_keys($listedStatus);
            $pendingStatus = $this->pendingType === 'reviewer'
                ? $keys[0] ?? null
                : $keys[1] ?? null;

            // Skip if reviewer pending type AND approval policy is disabled
            if ($this->pendingType === 'reviewer' && $this->approvalPolicy($moduleSlug) == false) {
                continue;
            }

            $query = $modelClass::organizationWide()
                ->with('statusFlags')
                ->whereHas('latestStatus', function ($query) use($pendingStatus){
                    $query->where('name', $pendingStatus);
                })
                ->when($category, function($query) use ($category){
                    $query->where('category', $category); // Instance of Invoice
                })
                ->when($this->approvalPolicy($moduleSlug) == false, function($query){
                    $query->pendingActionByUser(auser(), 'reviewer');
                })
                ->when(
                    $this->withAssignTrait &&
                    method_exists($modelClass, 'scopeAssignedToUser') &&
                    $this->approvalPolicy($moduleSlug) == true
                    , function($query, $modelClass) {
                        $query->assignedToUser(auser(), $this->pendingType);
                        $query->pendingActionByUser(auser(), $this->pendingType);

                        // EXTRA RULE: approvers only see docs AFTER reviewers are done
                        // if ($this->pendingType === 'approver') {
                        //     $query->allReviewersApproved();
                        // }
                    }
                )
                ->orderBy($needed_date, $this->sortDirection)  // Apply the sorting here
                ;

            // $noFilter = $noFilter->merge($query->get());
            // Filters on Builder
            $records = $query
                ->search($this->search)
                ->get()
                ->map(function ($record) use ($label, $amount_column, $needed_date, $moduleSlug) {
                    return (object) [
                        'module' => $label,
                        'code' => $record->code ?? 'N/A',
                        'amount' => $record->$amount_column,
                        // raw value for sorting
                        '_needed_date'  => Carbon::parse($record->$needed_date),
                        'needed_date' => Carbon::parse($record->$needed_date)->format('M d Y'),
                        'created_at' => $record->created_at->format('M d Y'),
                        'url' => $this->getShowUrl($record, $moduleSlug) ?? '#',
                    ];
                });

            $merged = $merged->merge($records);
        }

        // Sort merged by created_at desc
        $merged = $this->sortDirection === 'desc'
            ? $merged->sortByDesc('_needed_date')->values()
            : $merged->sortBy('_needed_date')->values();

        $entries = CollectionHelper::paginate($merged, 5);

        return view('livewire.dashboard.pending-approval-table', [
            'entries' => $entries,
            // 'wholeEntries' => $noFilter,
            'permission' => $permission
        ]);
    }

    private function getShowUrl($record, $moduleSlug = "")
    {
        $approvable = $record;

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

        return $this->getReturnPath(redirect: 'show', moduleSlug: $moduleSlug, parameters: $parameters);
    }

    private function getReturnPath($redirect, string $moduleSlug, $isView = false, array $parameters = [], array $query = [])
    {
        $userside = userside();
        $moduleGroup = $moduleSlug;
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
                    'For Review' => 'For Review',
                    'For Approval' => 'For Approval',
                    'Approved' => 'Approved',
                ];
                break;
            case 'Cash Advances':
                $statuses = [
                    'review' => 'review',
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
                case 'Project Cash Advances':
                $statuses = [
                    'review' => 'review',
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
                case 'Cash Vouchers':
                $statuses = [
                    'review' => 'review',
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
            case 'Check Vouchers':
                $statuses = [
                    'review' => 'review',
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
            case 'Petty Cash Vouchers':
                $statuses = [
                    'review' => 'review',
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
            case 'Telex Vouchers':
                $statuses = [
                    'review' => 'review',
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
            case 'Disbursement Vouchers':
                $statuses = [
                    'review' => 'review',
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
            case 'Sales Invoices':
                $statuses = [
                    'For Review' => 'For Review',
                    'For Approval' => 'For Approval',
                    'Approve' => 'Approved',
                ];
                break;
            case 'Service Invoices':
                $statuses = [
                    'For Review' => 'For Review',
                    'For Approval' => 'For Approval',
                    'Approve' => 'Approved',
                ];
                break;
            case 'Progress Billing':
                $statuses = [
                    'For Review' => 'For Review',
                    'For Approval' => 'For Approval',
                    'Approve' => 'Approved',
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

    protected function approvalPolicy($documentType)
    {
        // Get the organization ID (from model or current user's organization)
        $organizationId = $this->organization_id ?? auser()->organization->id;


        $policy = ApprovalPolicy::where('organization_id', $organizationId)
            ->where('document_type', $documentType)
            ->first();

        // If document type is not available, return null
        if (!$policy) {
            return true;
        }

        return $policy?->is_enabled == true;
    }
}
