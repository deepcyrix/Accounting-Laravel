<?php

namespace App\Exports\Reports\CwtSummary\CustomerTab;

use App\Models\Customer;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CustomerTabSheet implements WithMultipleSheets
{
    public $organization_id;

    public $category;

    public $startDate;

    public $endDate;

    public $sort;

    public $direction;


    public function __construct($organization_id, $category, $startDate, $endDate, $sort = 'defaultSort', $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->category = $category;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->sort = $sort;
        $this->direction = $direction;
    }


    public function sheets(): array
    {
        $sheets = [];

        $sheets['Customer CWT 2307 Summary'] = new CustomerTabExport(
            $this->organization_id,
            $this->category,
            $this->startDate,
            $this->endDate,
            $this->sort,
            $this->direction,
        );

        $category = $this->category ?? '';
        $startDate = date('Y-m-d', strtotime($this->startDate ?? '-6 days'));
        $endDate = date('Y-m-d', strtotime($this->endDate ?? 'now'));

        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
        $customers = Customer::where('organization_id', $this->organization_id)
            ->with([
                // 'projects',
                'invoices' => function($query) use($category, $timeStampStart, $timeStampEnd) {
                    $query->when($category, function($query, $category){
                        return $query->where('category', $category);
                    });
                    $query->whereHas('statusFlags', function ($q) {
                        $q->whereIn('name', ['Sent to client', 'Partially collected','Fully collected','Tax certificate on-hand'])
                            ->where('id', function ($q) {
                                $q->selectRaw('MAX(id)')
                                    ->from('status_flags')
                                    ->whereColumn('flaggable_id', 'invoices.id')
                                    ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                            });
                    });
                    $query->where('tax_code_id', '!=', null);
                    $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
                }
            ])
            ->whereHas('invoices', function($query) use($timeStampStart, $timeStampEnd){
                $query->where('organization_id', $this->organization_id);
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected','Fully collected','Tax certificate on-hand'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                });
                $query->where('tax_code_id', '!=', null);
                $query->whereBetween('inv_date', [$timeStampStart, $timeStampEnd]);
            })
            ->get();

        foreach($customers as $customer) {
            $sheets["{$customer->entry}"] = new CustomerInvoiceBreakdown(
                $customer->id,
                $this->organization_id,
                $this->category,
                $this->startDate,
                $this->endDate,
            );
        }
    
        return $sheets;
    }
}
