<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InHouseSalesTrendController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'In House Sales Trend for '.$organization->name],
        ];

        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-10 years'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));

        $rangeValidators = [
            'annually' => getValidYearsFromRange($startDate, $endDate),
        ];
        // $dateRanges = generateDateRange($startDate, $endDate);
        $validRanges = $rangeValidators['annually'];

        $invoiceVats = [
            'vat' => [],
            'vatx' => [],
            'vatz' => [],
        ];
        
        foreach ($validRanges as $range) {
            $timeStampStart = Carbon::parse($range['start_date'])->startOfDay();
            $timeStampEnd = Carbon::parse($range['end_date'])->endOfDay();
        
            $invoices = Invoice::organizationWide()
                ->with([
                    'invoiceItems' => function($query){
                        $query->where('vat_type', 'NVS');
                    }
                ])
                ->whereBetween('inv_date', [$timeStampStart, $timeStampEnd])
                ->get(['vatable', 'vatz', 'vatx', 'id']);
        
            // Store values in separate array indexes
            $invoiceVats[$range['end_date']]['vatable'] = $invoices->sum('vatable');
            $invoiceVats[$range['end_date']]['vatx'] = $invoices->sum('vatx');
            $invoiceVats[$range['end_date']]['vatz'] = $invoices->sum('vatz');
            $invoiceVats[$range['end_date']]['non-vat'] = $invoices->flatMap->invoiceItems->sum('subtotal');
        }        

        $dateRanges = array_map(fn($range) => $range['end_date'], $validRanges);

        return view('reports.in-house-sales.index', compact(
            'organization',
            'breadcrumbs',
            'dateRanges',
            'invoiceVats',
        ));
    }
}
