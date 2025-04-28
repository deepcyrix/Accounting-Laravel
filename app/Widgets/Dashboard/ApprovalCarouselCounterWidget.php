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

    protected function setModuleName($moduleTitlePlural)
    {
        $this->moduleTitlePlural = $moduleTitlePlural; // e.g. Sales Invoices
        $this->moduleSlug = strtolower(str_replace(' ', '-', $this->moduleTitlePlural)); // e.g. sales-invoices
    }

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $modules = [
            ['label' => 'Payment Requests', 'model' => \App\Models\Outflows\PaymentRequest::class],
            ['label' => 'Cash Vouchers', 'model' => \App\Models\Outflows\CashVoucher::class],
            ['label' => 'Check Vouchers', 'model' => \App\Models\Outflows\CheckVoucher::class],
            ['label' => 'Petty Cash Vouchers', 'model' => \App\Models\Outflows\PettyCashVoucher::class],
            ['label' => 'Telex Vouchers', 'model' => \App\Models\Outflows\TelexVoucher::class],
            ['label' => 'Vouchers', 'model' => \App\Models\Outflows\Voucher::class],
            ['label' => 'Debit Notes', 'model' => \App\Models\Inflows\DebitNote::class],
        ];
        shuffle($modules);

        $moduleCounts = [];

        foreach ($modules as $label => $module) {
            $label = $module['label'];
            $modelClass = $module['model'];
            $this->setModuleName($label);
            if (!class_exists($modelClass)) continue;

            $listedStatus = $this->widgetListStatuses($label);
            $pendingStatus = array_key_first($listedStatus);
            $approvedStatus = array_key_last($listedStatus);
    
            // $query = $modelClass::organizationWide(); // assumes shared scope
            $pending = $modelClass::organizationWide()->statusSort($pendingStatus, $listedStatus)->count();
            $approved = $modelClass::organizationWide()->statusSort($approvedStatus, $listedStatus)->count();

            $pending_url = $this->getReturnPath('index', false, ['status' => $pendingStatus]);
            $approved_url = $this->getReturnPath('index', false, ['status' => $approvedStatus]);
    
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


    private function getReturnPath($redirect, $isView = false, array $query = [])
    {
        $userside = userside();
        $moduleGroup = $this->moduleSlug;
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
