<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\SalesDetail\Consolidated;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Customer;
use App\Models\Project;
use App\Services\Reports\SalesDetailReport\PrepareDataService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SalesDetailController extends Controller
{
    public function prepareIndexData($request, $isPaginated)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Sales Details Report for '.$organization->name],
        ];

        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (! $dateRange[1]) {
                session()->flash('error', 'Invalid date range!'.json_encode($dateRange));
            } else {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
                $request->validate([
                    'start_date' => 'required|date_format:m/d/Y|before_or_equal:end_date',
                    'end_date' => 'required|date_format:m/d/Y|after_or_equal:start_date',
                ]);
            }
        }

        $customer = null;
        if (request()->customer_code) {
            $customer = Customer::where('code', request()->customer_code)->firstOrFail();
        }

        $project = null;
        if (request()->project_code) {
            $project = Project::where('code', request()->project_code)->firstOrFail();
        }

        $category = request()->select_invoices;

        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));

        $search = $request->get('search', '');
        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();

        $prepareDataService = new PrepareDataService;
        $totals = $prepareDataService->calculateIndexData(
            organization_id: $organization->id,
            search: $search,
            startDate: $timeStampStart,
            endDate: $timeStampEnd,
            category: $category,
            customer: $customer,
            project: $project,
            isPaginated: true,
            sort: $request->input('sort', 'inv_date'),
            direction: $request->input('direction', 'asc'),
        );

        return array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'customer' => $customer,
            'project' => $project,
        ], $totals);
    }

    public function index(Request $request)
    {
        $data = $this->prepareIndexData($request, true);

        return view('reports.sales-details.index', $data);
    }

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        if ($request->period_range) {
            $dateRange = explode(' - ', $request->period_range);
            if (! empty($dateRange[1])) {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
            }
        }

        $category = request()->get('select_invoices');
        $startDate = date('Y-m-d', strtotime($request->start_date ?? now()->startOfYear()->toDateString()));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? now()->endOfYear()->toDateString()));
        $search = request()->get('search');
        // $categories = request()->get('categories', []);
        $customer = request()->get('customer_code', null);
        $project = request()->get('project_code', null);

        $exportClass = new Consolidated(
            organization_id: $organization->id,
            category: $category,
            startDate: $startDate,
            endDate: $endDate,
            search: $search,
            // $categories,
            customer: $customer,
            project: $project,
            sort: request()->get('sort'),
            direction: request()->get('direction', 'asc'),
        );
        $returnRoute = 'portal.sales-details.index';

        ProcessExport::dispatch(
            $exportClass,
            $request->file_name,
            $user,
            'local_public'
        )
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route($returnRoute, array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
