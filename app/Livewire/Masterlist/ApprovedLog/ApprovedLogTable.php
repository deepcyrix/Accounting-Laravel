<?php

namespace App\Livewire\Masterlist\ApprovedLog;

use App\Helpers\CollectionHelper;
use App\Models\Approvable;
use Illuminate\Support\Facades\Route;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class ApprovedLogTable extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $entries;
    public $table_type;

    public $selectedModule;
    public $startDate;
    public $endDate;

    protected $moduleSlug; // e.g. sales-invoices
    public $moduleTitlePlural; // e.g. Sales Invoices
    public $moduleTitleSingular; // e.g. Sales Invoice

    public function mount($table_type)
    {
        if ($table_type) {
            $this->table_type = $table_type;
            $this->fetchDataVia($table_type);
        }
        else {
            $this->entries = collect();
        }
    }

    public function resetEndDate()
    {
        $this->endDate = null;
    }

    protected function setModuleName($moduleBasename)
    {
        $this->moduleSlug = Str::kebab(Str::plural($moduleBasename));; // e.g. sales-invoices
        $this->moduleTitlePlural =ucwords(kebabToWords($this->moduleSlug)); // e.g. Sales Invoices
        $this->moduleTitleSingular = singularize($this->moduleTitlePlural); // e.g. Sales Invoice
    }

    public function fetchDataVia($table_type)
    {
        if ($table_type == 'user_based') {
            $this->entries = $this->fetchUserApprovables();
        }
        else if ($table_type == 'organization_based') {
            $this->entries = $this->fetchOrganizationApprovables();
        }
        else {
            $this->entries = collect();
        }
    }

    public function fetchUserApprovables()
    {
        $approvables = Approvable::where('creator_id', auser()->id)
            ->with('approvable')
            ->when($this->startDate, function ($query) {
                $query->whereDate('date_approved', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('date_approved', '<=', $this->endDate);
            })
            ->when($this->selectedModule, function ($query) {
                $query->where('approvable_type', $this->selectedModule);
            })
            ->orderBy('date_approved', 'desc')
            ->get()
            ->filter(function($query){
                return $query->approvable && $query->approvable->organization_id == auser()->organization->id;
            })
            ->map(function($record){
                $this->setModuleName(class_basename($record->approvable_type));

                $amountField = collect(['total_amt', 'total_amount', 'amount'])->first(
                    fn($field) => isset($record->approvable->$field)
                );
                return (object) [
                    'code' => $record->code,
                    'module' => $this->moduleTitleSingular,
                    'module_code' => $record->approvable->code ?? 'N/A',
                    'amount' => format2Dec($record->approvable->$amountField),
                    'approved_date' => date('M d Y', strtotime($record->date_approved)),
                    'approved_by' => $record->creator?->full_name ?? "Deleted User",
                    'remarks' => $record->remarks,
                    'url' => $this->getReturnPath(redirect: 'show', parameters: [encrypt($record->approvable->code)]) ?? '#',
                ];
            });

        return $approvables;
    }

    public function fetchOrganizationApprovables()
    {
        $approvables = Approvable::
            with('approvable')
            ->when($this->startDate, function ($query) {
                $query->whereDate('date_approved', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('date_approved', '<=', $this->endDate);
            })
            ->when($this->selectedModule, function ($query) {
                $query->where('approvable_type', $this->selectedModule);
            })
            ->orderBy('date_approved', 'desc')
            ->get()
            ->filter(function($query){
                return $query->approvable && $query->approvable->organization_id == auser()->organization->id;
            })
            ->map(function($record){
                $this->setModuleName(class_basename($record->approvable_type));

                $amountField = collect(['total_amt', 'total_amount', 'amount'])->first(
                    fn($field) => isset($record->approvable->$field)
                );
                return (object) [
                    'code' => $record->code,
                    'module' => $this->moduleTitleSingular,
                    'module_code' => $record->approvable->code ?? 'N/A',
                    'amount' => format2Dec($record->approvable->$amountField),
                    'approved_date' => date('M d Y', strtotime($record->date_approved)),
                    'approved_by' => $record->creator?->full_name ?? "Missing User",
                    'remarks' => $record->remarks,
                    'url' => $this->getShowUrl($record) ?? '#',
                ];
            });
        
        return $approvables;
    }

    public function filter($table_type)
    {
        if ($this->table_type) {
            $this->fetchDataVia($this->table_type);
        }
        else {
            $this->entries = collect();
        }
    }

    private function getShowUrl($record)
    {
        $approvable = $record->approvable;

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


    public function render()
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

        if ($this->table_type) {
            $this->fetchDataVia($this->table_type);
        }
        else {
            $this->entries = collect();
        }

        $entries_paginated = CollectionHelper::paginate($this->entries, 10);

        return view('livewire.masterlist.approved-log.approved-log-table',[
            'records' => $entries_paginated,
            'modules' => $modules,
        ]);
    }
}
