<?php

namespace App\Widgets\Dashboard;

use App\Models\Approvable;
use App\Models\Outflows\PaymentRequest;
use Arrilot\Widgets\AbstractWidget;
use Illuminate\Support\Facades\Route;

class ApprovalCarouselCounterWidget extends AbstractWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    // public $reloadTimeout = 10;

    protected $moduleSlug; // e.g. sales-invoices
    public $moduleTitlePlural; // e.g. Sales Invoices

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $modules = [
            // Outflows
            [
                'label' => 'Payment Requests',
                'slug'  => 'payment-requests',
                'model' => \App\Models\Outflows\PaymentRequest::class,
            ],
            [
                'label' => 'Cash Vouchers',
                'slug'  => 'cash-vouchers',
                'model' => \App\Models\Outflows\CashVoucher::class,
            ],
            [
                'label' => 'Cash Advances',
                'slug'  => 'cash-advances',
                'model' => \App\Models\Outflows\CashAdvance::class,
            ],
            [
                'label' => 'Project Cash Advances',
                'slug'  => 'project-cash-advances',
                'model' => \App\Models\Outflows\ProjectCashAdvance::class,
            ],
            [
                'label' => 'Check Vouchers',
                'slug'  => 'check-vouchers',
                'model' => \App\Models\Outflows\CheckVoucher::class,
            ],
            [
                'label' => 'Petty Cash Vouchers',
                'slug'  => 'petty-cash-vouchers',
                'model' => \App\Models\Outflows\PettyCashVoucher::class,
            ],
            [
                'label' => 'Telex Vouchers',
                'slug'  => 'telex-vouchers',
                'model' => \App\Models\Outflows\TelexVoucher::class,
            ],
            [
                'label' => 'Disbursement Vouchers',
                'slug'  => 'vouchers',
                'model' => \App\Models\Outflows\Voucher::class,
            ],
            // Inflows
            [
                'label' => 'Sales Invoices',
                'slug'  => 'sales-invoices',
                'category' => 'sales',
                'model' => \App\Models\Inflows\Invoice::class,
            ],
            [
                'label' => 'Service Invoices',
                'slug'  => 'service-invoices',
                'category' => 'service',
                'model' => \App\Models\Inflows\Invoice::class,
            ],
            [
                'label' => 'Progress Billing',
                'slug'  => 'progress-billing-invoices',
                'category' => 'progress-billing',
                'model' => \App\Models\Inflows\Invoice::class,
            ],
            [
                'label' => 'Debit Notes',
                'slug'  => 'debit-notes',
                'model' => \App\Models\Inflows\DebitNote::class,
            ],
        ];

        $modules = array_filter($modules, function ($module) {
            return auth()->user()->can('list '.$module['slug']);
        });

        shuffle($modules);

        $moduleCounts = [];

        foreach ($modules as $label => $module) {
            $label = $module['label'];
            $slug       = $module['slug'];
            $modelClass = $module['model'];
            $category = isset($module['category']) ? $module['category'] : null;
            if (!class_exists($modelClass)) continue;

            $listedStatus = $this->widgetListStatuses($label);
            $pendingStatus = array_key_first($listedStatus);
            $approvedStatus = array_key_last($listedStatus);
    
            // $query = $modelClass::organizationWide(); // assumes shared scope
            $pending = $modelClass::organizationWide()
                ->statusSort($pendingStatus, $listedStatus)
                ->when($category, function($query) use ($category){
                    $query->where('category', $category);
                })
                ->count();
            $approved = $modelClass::organizationWide()
                ->when($category, function($query) use ($category){
                    $query->where('category', $category);
                })
                ->statusSort($approvedStatus, $listedStatus)
                ->count();

            $pending_url = $this->getReturnPath(
                redirect: 'index', 
                moduleSlug: $slug,
                isView: false, 
                query: ['status' => $pendingStatus]);
            $approved_url = $this->getReturnPath(
                redirect: 'index',
                moduleSlug: $slug,
                isView: false, 
                query: ['status' => $approvedStatus]);
    
            $moduleCounts[] = [
                'name' => $label,
                'pending' => $pending,
                'approved' => $approved,
                'pending_url' => $pending_url,
                'approved_url' => $approved_url,
            ];
        }

        return view('widgets.dashboard.approval_carousel_counter_widget', [
            'config' => $this->config,
            'moduleCounts' => $moduleCounts,
        ]);
    }


    private function getReturnPath($redirect, string $moduleSlug, $isView = false, array $query = [])
    {
        $userside = userside();
        $moduleGroup = $moduleSlug;
        $routeName = "$userside.$moduleGroup.$redirect";
    
        if (Route::has($routeName)) {
            $path = route($routeName, [], false); // relative path only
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
    // private function getReturnPath($redirect, $isView = false)
    // {
    //     $userside = userside();
    //     $moduleGroup = $this->moduleSlug;

    //     return "$userside.$moduleGroup.$redirect";
    // }

    protected function widgetListStatuses($model)
    {
        switch ($model) {
            // Outflow
            case 'Payment Requests':
                $statuses = [
                    'For Approval' => 'For Approval',
                    'Approved' => 'Approved',
                ];
                break;
            case 'Cash Advances':
                $statuses = [
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
                ];
                break;
            case 'Project Cash Advances':
                $statuses = [
                    'submitted' => 'submitted',
                    'uploaded' => 'uploaded',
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
            // Inflow
            case 'Sales Invoices':
                $statuses = [
                    'For Approval' => 'For Approval',
                    'Approved' => 'Approved',
                ];
                break;
            case 'Service Invoices':
                $statuses = [
                    'For Approval' => 'For Approval',
                    'Approved' => 'Approved',
                ];
                break;
            case 'Progress Billing':
                $statuses = [
                    'For Approval' => 'For Approval',
                    'Approved' => 'Approved',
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
