<?php

namespace App\Livewire\Masterlist\ReviewedLog;

use App\Models\Approvable;
use Illuminate\Support\Facades\Route;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class ReviewedLogTable extends Component
{
    use WithPagination;
    use WithoutUrlPagination;

    public $table_type; // 'organization_based' or 'user_based'
    public $selectedModule;
    public $startDate;
    public $endDate;

    protected $moduleSlug;
    public $moduleTitlePlural;
    public $moduleTitleSingular;

    protected $queryString = [
        'selectedModule' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => ''],
    ];

    public function mount($table_type)
    {
        $this->table_type = $table_type;
        // Dispatch initial filter values when component mounts
        $this->dispatchFilterValues();
    }

    public function resetEndDate()
    {
        $this->endDate = null;
        $this->dispatchFilterValues();
    }

    public function updatingSelectedModule()
    {
        $this->resetPage();
    }

    public function updatedSelectedModule()
    {
        $this->dispatchFilterValues();
    }

    public function updatingStartDate()
    {
        $this->resetPage();
    }

    public function updatedStartDate()
    {
        $this->dispatchFilterValues();
    }

    public function updatingEndDate()
    {
        $this->resetPage();
    }

    public function updatedEndDate()
    {
        $this->dispatchFilterValues();
    }

    public function filter()
    {
        $this->resetPage();
        $this->dispatchFilterValues();
    }

    /**
     * Dispatch filter values to the parent page
     */
    protected function dispatchFilterValues()
    {
        $this->dispatch('review-filters-updated',
            selectedModule: $this->selectedModule,
            startDate: $this->startDate,
            endDate: $this->endDate
        );
    }

    protected function setModuleName($moduleBasename)
    {
        $this->moduleSlug = Str::kebab(Str::plural($moduleBasename));
        $this->moduleTitlePlural = ucwords(kebabToWords($this->moduleSlug));
        $this->moduleTitleSingular = singularize($this->moduleTitlePlural);
    }

    private function getBaseQuery()
    {
        $query = Approvable::with(['approvable', 'creator'])
            ->whereHas('approvable', function($query) {
                $query->where('organization_id', auser()->organization->id);
            })
            ->where('type', 'reviewer');

        // Apply user-based filtering if needed
        if ($this->table_type == 'user_based') {
            // For user-based, only show reviews done by the current user
            $query->where('creator_id', auser()->id);
        }
        // For organization-based, no additional user filter - shows all reviewers in the org

        // Apply date filters
        $query->when($this->startDate, function ($query) {
                $query->whereDate('date_approved', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                $query->whereDate('date_approved', '<=', $this->endDate);
            })
            ->when($this->selectedModule, function ($query) {
                $query->where('approvable_type', $this->selectedModule);
            })
            ->orderBy('date_approved', 'desc');

        return $query;
    }

    private function formatRecord($record)
    {
        $approvable = $record->approvable;
        $approvableType = class_basename($record->approvable_type);

        // Special handling for Invoice to show category
        if ($approvable instanceof \App\Models\Inflows\Invoice) {
            // Map category to display name
            $categoryDisplay = match($approvable->category) {
                'sales' => 'Sales Invoice',
                'service' => 'Service Invoice',
                'progress-billing' => 'Progress Billing Invoice',
                default => 'Invoice'
            };
            $this->setModuleName($approvableType);
            $moduleDisplay = $categoryDisplay;
        } else {
            $this->setModuleName($approvableType);
            $moduleDisplay = $this->moduleTitleSingular;
        }

        $amountField = collect(['total_amt', 'total_amount', 'amount', 'total', 'budget_amt'])->first(
            fn($field) => isset($approvable->$field)
        );

        $url = $this->getShowUrl($record);

        return (object) [
            'code' => $record->code,
            'module' => $moduleDisplay,
            'module_code' => $approvable->code ?? 'N/A',
            'amount' => format2Dec($approvable->$amountField ?? 0),
            'review_date' => date('M d Y', strtotime($record->date_approved)),
            'reviewed_by' => $record->creator?->full_name ??
                ($this->table_type == 'user_based' ? "Deleted User" : "Missing User"),
            'reviewed_by_id' => $record->creator_id,
            'remarks' => $record->remarks,
            'url' => $url,
        ];
    }

    private function getShowUrl($record)
    {
        $approvable = $record->approvable;

        if ($approvable instanceof \App\Models\Inflows\Invoice) {
            return $approvable->route_link;
        }

        $this->setModuleName(class_basename($record->approvable_type));

        $parameters = [encrypt($approvable->code)];

        if ($approvable instanceof \App\Models\Inflows\DebitNote) {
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
            $path = route($routeName, $parameters, false);
        } else {
            return '#';
        }

        if (!empty($query)) {
            $queryString = http_build_query($query);
            return $path . '?' . $queryString;
        }

        return $path;
    }

    public function isUserBased()
    {
        return $this->table_type == 'user_based';
    }

    public function isOrganizationBased()
    {
        return $this->table_type == 'organization_based';
    }

    public function getCurrentUserName()
    {
        return auser()->full_name;
    }

    public function render()
    {
        $modules = [
            ['label' => 'Payment Requests', 'model' => \App\Models\Outflows\PaymentRequest::class],
            ['label' => 'Cash Advances', 'model' => \App\Models\Outflows\CashAdvance::class],
            ['label' => 'Project Cash Advances', 'model' => \App\Models\Outflows\ProjectCashAdvance::class],
            ['label' => 'Cash Vouchers', 'model' => \App\Models\Outflows\CashVoucher::class],
            ['label' => 'Check Vouchers', 'model' => \App\Models\Outflows\CheckVoucher::class],
            ['label' => 'Petty Cash Vouchers', 'model' => \App\Models\Outflows\PettyCashVoucher::class],
            ['label' => 'Telex Vouchers', 'model' => \App\Models\Outflows\TelexVoucher::class],
            ['label' => 'Vouchers', 'model' => \App\Models\Outflows\Voucher::class],
            ['label' => 'Debit Notes', 'model' => \App\Models\Inflows\DebitNote::class],
            ['label' => 'Invoices', 'model' => \App\Models\Inflows\Invoice::class],
        ];

        // Get paginated results
        $records = $this->getBaseQuery()
            ->paginate(10)
            ->through(fn($record) => $this->formatRecord($record));

        return view('livewire.masterlist.reviewed-log.reviewed-log-table', [
            'records' => $records,
            'modules' => $modules,
            'view_type' => $this->table_type,
            'current_user' => $this->getCurrentUserName(),
        ]);
    }
}
