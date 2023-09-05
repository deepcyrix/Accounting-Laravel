<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\SalesOrder;

use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\ProjectCashAdvance;

use App\Models\ExportRequest;
use App\Jobs\ExportDataJob;
use App\Http\Controllers\Controller;
use App\Models\Outflows\TelexItem;
use Illuminate\Http\Request;
use Storage;

class DataController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $modules = getDocModules();
        $search = $request->get('search', '');
        $exportRequests = ExportRequest::organizationWide()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.organization.data-exports.tabler', compact('exportRequests'));
        }

        return view('portal.organization.data-exports.index', compact(
            'breadcrumbs', 'organization', 'modules', 'exportRequests'
        ));
    }

    public function store(Request $request)
    {
        $modulesJson = json_encode($request->modules);
        $uniqueDir = uniqid();
        $exportDir = 'exports/' . $uniqueDir;

        if (!Storage::exists($exportDir)) {
            Storage::makeDirectory($exportDir);
        }

        $data = [];
        $includedModels = [
            'acknowledgement-receipts' => AcknowledgementReceipt::class,
            'other-inflows' => OtherInflow::class,
            'payment-requests' => PaymentRequest::class,
            'budget-allocations' => BudgetAllocation::class,
            'cash-advances' => CashAdvance::class,
            'project-cash-advances' => ProjectCashAdvance::class,
            'cash-vouchers' => CashVoucher::class,
            'check-vouchers' => CheckVoucher::class,
            'petty-cash-vouchers' => PettyCashVoucher::class,
            'telex-vouchers' => TelexVoucher::class
        ];

        // $sos = SalesOrder::whereBetween('created_at', [$request->start_date, $request->end_date])->get();
        // dd($sos);

        // $start_date = $request->start_date . ' T00:00:00.000000Z';
        // $end_date = $request->end_date . ' T23:59:59.999999Z';

        // foreach ($request->modules as $module) {
        //     if (array_key_exists($module, $includedModels)) {
        //         $modelClass = $includedModels[$module];
        //         $records = $modelClass::whereBetween('created_at', [
        //             $start_date, $end_date
        //         ])->get();
        //         $data = array_merge($data, $records->toArray());
        //     }
        // }

        // $modulesWithCategories = [
        //     'sales-invoices' => 'sales-invoices',
        //     'service-invoices' => 'service-invoices',
        //     'progress-billing-invoices' => 'progress-billing-invoices',
        // ];

        // foreach ($request->modules as $module) {
        //     if (array_key_exists($module, $modulesWithCategories)) {
        //         $category = $modulesWithCategories[$module];
        //         $records = Invoice::where('category', $category)
        //             ->whereBetween('created_at', [
        //                 $request->start_date, $request->end_date
        //             ])
        //             ->get();
        //         $data = array_merge($data, $records->toArray());
        //     }
        // }

        $orderModules = [
            'job-orders' => 'job-orders',
            'sales-orders' => 'sales-orders',
        ];

        foreach ($request->modules as $module) {
            if (array_key_exists($module, $orderModules)) {
                $category = $orderModules[$module];
                dd(SalesOrder::organizationWide()->categoryWide($category)->get());
                $records = SalesOrder::organizationWide()
                    ->categoryWide($category)
                    ->whereBetween('created_at', [
                        $request->start_date, $request->end_date
                    ])->get();
                $data = array_merge($data, $records->toArray());
            }
        }

        dd($data, $request->start_date, $request->end_date);

        dd($request, $modulesJson);
        // ExportDataJob::dispatch();
    }
}
