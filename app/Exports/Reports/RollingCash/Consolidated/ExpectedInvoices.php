<?php

namespace App\Exports\Reports\RollingCash\Consolidated;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ExpectedInvoices implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public $organization_id;

    public $reportDate;

    public $period;

    public $categories;

    public $sort;

    public $direction;

    public function __construct($organization_id, $reportDate, $period, $categories, $sort = null, $direction = 'asc')
    {
        $this->organization_id = $organization_id;
        $this->reportDate = $reportDate;
        $this->period = $period;
        $this->categories = $categories;
        $this->sort = $sort;
        $this->direction = $direction;
    }

    public function title(): string
    {
        return "Schedule 1: Expected Invoice Collections";
    }

    public function view() : View
    {
        $titleRange = getTitleRangeRolling($this->reportDate, $this->period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];

        $encryptedIds = $this->categories ?? [];

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $invoices = Invoice::where('organization_id', $this->organization_id)
            ->with([
                'customer',
                'project',
                'histories',
                'invoiceItems' => function ($query) {
                    $query->limit(1);
                }
            ])
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->where('due_date', '<=', end($rangeFromNow))
            // ->whereIn('collection_status', ['unpaid', 'partial'])
            ->where(function ($query) {
                $query->whereHas('statusFlags', function ($q) {
                    $q->whereIn('name', ['Sent to client', 'Partially collected'])
                        ->where('id', function ($q) {
                            $q->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', 'invoices.id')
                                ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                        });
                })
                    ->orWhere(function ($q) {
                        $q->whereHas('statusFlags', function ($q) {
                            $q->where('name', 'Tax certificate on-hand')
                                ->where('id', function ($q) {
                                    $q->selectRaw('MAX(id)')
                                        ->from('status_flags')
                                        ->whereColumn('flaggable_id', 'invoices.id')
                                        ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                                });
                        })
                            ->whereHas('statusFlags', function ($q) {
                                $q->where('name', 'Partially collected');
                            })
                            ->whereDoesntHave('statusFlags', function ($q) {
                                $q->where('name', 'Fully collected');
                            });
                    });
            })
            ->where(function ($query) {
                $query->where(function ($query) {
                    $query->whereHas('statusFlags', function ($q) {
                        $q->where('name', 'Fully collected');
                    })
                        ->whereNotNull('invoices.tax_code_id');
                })
                ->orWhereDoesntHave('statusFlags', function ($q) {
                    $q->where('name', 'Fully collected');
                });
            })
            ->orderBy('due_date')
            // ->paginate(50, ['*'], 'invoices')
            ->get()
            ->map(function($query){
                $query->grand_total = $query->total - ($query->histories->sum('pivot.amount') + $query->ewt);
                return $query;
            })
            ;

        if ($this->sort) {
            $descending = $this->direction === 'desc';
            $invoices = $invoices->sortBy(
                fn ($record) => match ($this->sort) {
                    'project' => $record->project?->name,
                    'customer' => $record->customer?->entry,
                    'code' => $record->code,
                    'description' => $record->invoiceItems->first()?->description,
                    'category' => kebabToWords($record->category),
                    'due_date' => $record->due_date,
                    'amount' => $record->grand_total,
                    default => $record->{$this->sort} ?? null,
                },
                SORT_REGULAR,
                $descending
            )->values();
        }

        return view('exports.reports.rolling-cash.consolidated.expected-invoices',[
            'invoices' => $invoices,
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1 // Column e.g 12,0000
        ];
    }
}
