<?php

namespace App\Livewire\Dashboard;

use App\Helpers\CollectionHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class CreatedPendingDocument extends Component
{

    use WithPagination;
    use WithoutUrlPagination;

    public $sortDirection = 'desc';
    public $search = '';

    public $selectedModules;

    public function mount(
        $selectedModules = [],
    )
    {
        $this->selectedModules = $selectedModules;
    }

    public function updatedSortDirection()
    {
        $this->resetPage();  // Reset pagination when sorting changes
    }

    public function render()
    {
        $modules = [
            [
                'label' => 'Payment Requests',
                'slug'  => 'payment-requests',
                'model' => \App\Models\Outflows\PaymentRequest::class,
                'amount_column' => 'total_amt',
                'description_column' => 'purpose',
                'needed_date'   => 'req_payment_date',
            ],
            [
                'label' => 'Cash Advances',
                'slug'  => 'cash-advances',
                'model' => \App\Models\Outflows\CashAdvance::class,
                'amount_column' => 'budget_amt',
                'description_column' => 'purpose',
                'needed_date'   => 'request_date',
            ],
            [
                'label' => 'Project Cash Advances',
                'slug'  => 'project-cash-advances',
                'model' => \App\Models\Outflows\ProjectCashAdvance::class,
                'amount_column' => 'budget_amt',
                'description_column' => 'purpose',
                'needed_date'   => 'request_date',
            ],
            [
                'label' => 'Cash Vouchers',
                'slug'  => 'cash-vouchers',
                'model' => \App\Models\Outflows\CashVoucher::class,
                'amount_column' => 'total_amt',
                'description_column' => 'purpose',
                'needed_date'   => 'date',
            ],
            [
                'label' => 'Check Vouchers',
                'slug'  => 'check-vouchers',
                'model' => \App\Models\Outflows\CheckVoucher::class,
                'amount_column' => 'total_amt',
                'description_column' => 'purpose',
                'needed_date'   => 'date',
            ],
            [
                'label' => 'Petty Cash Vouchers',
                'slug'  => 'petty-cash-vouchers',
                'model' => \App\Models\Outflows\PettyCashVoucher::class,
                'amount_column' => 'total_amt',
                'description_column' => 'purpose',
                'needed_date'   => 'date',
            ],
            [
                'label' => 'Telex Vouchers',
                'slug'  => 'telex-vouchers',
                'model' => \App\Models\Outflows\TelexVoucher::class,
                'amount_column' => 'total_amt',
                'description_column' => 'purpose',
                'needed_date'   => 'date',
            ],
            [
                'label' => 'Disbursement Vouchers',
                'slug'  => 'vouchers',
                'model' => \App\Models\Outflows\Voucher::class,
                'amount_column' => 'total_amt',
                'description_column' => 'purpose',
                'needed_date'   => 'date',
            ],
            // Inflows

            [
                'label' => 'Sales Invoices',
                'slug'  => 'sales-invoices',
                'category' => 'sales',
                'model' => \App\Models\Inflows\Invoice::class,
                'amount_column' => 'total',
                'description_column' => 'purpose',
                'needed_date'   => 'due_date',
            ],
            [
                'label' => 'Service Invoices',
                'slug'  => 'service-invoices',
                'category' => 'service',
                'model' => \App\Models\Inflows\Invoice::class,
                'amount_column' => 'total',
                'description_column' => 'purpose',
                'needed_date'   => 'due_date',
            ],
            [
                'label' => 'Progress Billing',
                'slug'  => 'progress-billing-invoices',
                'category' => 'progress-billing',
                'model' => \App\Models\Inflows\Invoice::class,
                'amount_column' => 'total',
                'description_column' => 'purpose',
                'needed_date'   => 'due_date',
            ],
            [
                'label' => 'Debit Notes',
                'slug'  => 'debit-notes',
                'model' => \App\Models\Inflows\DebitNote::class,
                'amount_column' => 'total_amount',
                'description_column' => 'purpose',
                'needed_date'   => 'date',
            ],
        ];

        $selectedModules = collect($this->selectedModules)->values()->all();
        $permission = 'list';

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
            $description_column = $module['description_column'];
            $needed_date = $module['needed_date'];
            $category = isset($module['category']) ? $module['category'] : null;

            if (!class_exists($modelClass)) continue;

            $listedStatus = $this->widgetListStatuses($label);
            $pendingStatuses = array_slice(array_keys($listedStatus), 0, 2);

            $query = $modelClass::organizationWide()
                ->with('statusFlags')
                ->whereHas('latestStatus', function ($query) use ($pendingStatuses) {
                    $query->whereIn('name', $pendingStatuses);
                })
                ->when($category, function($query) use ($category){
                    $query->where('category', $category); // Instance of Invoice
                })
                ->where('creator_id', auser()->id)
                ->orderBy($needed_date, $this->sortDirection)  // Apply the sorting here
                ;

            // Filters on Builder
            $records = $query
                ->search($this->search)
                ->get()
                ->map(function ($record) use ($label, $amount_column, $description_column, $needed_date, $moduleSlug) {
                    // $reviewStatus = $this->getReviewStatus($record);
                    return (object) [
                        'module' => $label,
                        'code' => $record->code ?? 'N/A',
                        'amount' => $record->$amount_column,
                        'description' => $record->$description_column,
                        // raw value for sorting
                        '_needed_date'  => Carbon::parse($record->$needed_date),
                        'needed_date' => Carbon::parse($record->$needed_date)->format('M d Y'),
                        'created_at' => $record->created_at->format('M d Y'),
                        'url' => $this->getShowUrl($record, $moduleSlug) ?? '#',
                        // 'review_status' => $reviewStatus,
                    ];
                });

            $merged = $merged->merge($records);
        }

        // Sort merged by created_at desc
        $merged = $this->sortDirection === 'desc'
            ? $merged->sortByDesc('_needed_date')->values()
            : $merged->sortBy('_needed_date')->values();

        $entries = CollectionHelper::paginate($merged, 5);

        return view('livewire.dashboard.created-pending-document', [
            'entries' => $entries,
            'permission' => 'list'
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

    private function getReviewStatus($record)
    {
        $status = $record->latestStatus->name ?? 'Unknown';
        $hasReviewers = $record->assignees->where('type', 'reviewer')->count();
        $hasApprovers = $record->assignees->where('type', 'approver')->count();

        // Check if any review is rejected
        $hasRejection = $record->reviews()
            ->where('decision', 'needs_revision')
            ->exists();

        // Check if has approval policy enabled
        $isApprovalPolicyEnabled = $record->isApprovalPolicyEnabled();

        return [
            'status' => $status,
            'has_reviewers' => $hasReviewers,
            'has_approvers' => $hasApprovers,
            'has_rejection' => $hasRejection,
            'needs_approval' => $isApprovalPolicyEnabled,
        ];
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
}
