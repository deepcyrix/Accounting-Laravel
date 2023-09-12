<?php

namespace App\Http\Controllers\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Core\OrderController;
use App\Http\Requests\Portal\SalesOrderStoreRequest;
use App\Http\Requests\Portal\SalesOrderUpdateRequest;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Inflows\OrderItemBreakdown;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
use App\Models\Organization;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Rap2hpoutre\FastExcel\FastExcel;

class BaseOrderController extends Controller
{
    protected $moduleClass = SalesOrder::class;
    protected $kbModulePlural;
    protected $ucModulePlural;
    protected $ucModuleSingle;

    public function __construct($kbModulePlural)
    {
        $this->kbModulePlural = $kbModulePlural;
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userSide = userSide();
        $moduleGroup = $isView ? "inflows.$this->kbModulePlural" : $this->kbModulePlural;

        return "$userSide.$moduleGroup.$redirect";
    }

    private function getOrganization()
    {
        return auser()->organization;
    }

    private function getCategory()
    {
        return moduleCategory($this->kbModulePlural);
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', SalesOrder::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Sales Orders for ' . $organization->name],
        ];

        $listedStatus = [
            'Draft',
            'Sent to client',
            'Approved by client',
            'With sales invoice',
            'Fulfilled',
        ];

        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $salesOrders = SalesOrder::organizationWide()
            ->whereCategory('sales')
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $salesOrders = setSessionDateRangePaginate($request, 'salesOrders', $salesOrders, 'date');
        $request->session()->put('category', 'sales');

        if ($request->ajax()) {
            return view(userSide() . '.inflows.sales-orders.table', compact('salesOrders'));
        }

        return view(userSide() . '.inflows.sales-orders.index', compact('breadcrumbs', 'salesOrders', 'listedStatus'));
    }

}
