<?php

namespace App\Exports\Core\ApprovedEntries;

use App\Models\Approvable;
use App\Models\Inflows\Invoice as InflowsInvoice;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ApprovedEntriesExport implements FromView, ShouldAutoSize, WithColumnFormatting, WithStyles
{
    public $organization_id;
    public $table_type;
    public $selectedModule;
    public $startDate;
    public $endDate;
    public $user_id;

    public function __construct($organization_id, $table_type = 'organization_based', $selectedModule = null, $startDate = null, $endDate = null, $user_id = null)
    {
        $this->organization_id = $organization_id;
        $this->table_type = $table_type;
        $this->selectedModule = $selectedModule;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->user_id = $user_id;
    }

    protected function getModuleDisplay($approvable)
    {
        // Special handling for Invoice to show category
        if ($approvable instanceof \App\Models\Inflows\Invoice) {
            return match($approvable->category) {
                'sales' => 'Sales Invoice',
                'service' => 'Service Invoice',
                'progress-billing' => 'Progress Billing Invoice',
                default => 'Invoice'
            };
        }

        // For other modules, get the class name and format it
        $className = class_basename($approvable);
        // Convert CamelCase to words
        return preg_replace('/(?<!^)[A-Z]/', ' $0', $className);
    }

    protected function getAmountField($approvable)
    {
        $amountFields = ['total_amt', 'total_amount', 'amount', 'total', 'budget_amt'];
        foreach ($amountFields as $field) {
            if (isset($approvable->$field)) {
                return $field;
            }
        }
        return null;
    }

    protected function getRecords()
    {
        // Build query exactly like the Livewire component
        $query = Approvable::with(['approvable', 'creator'])
            ->whereHas('approvable', function($query) {
                $query->where('organization_id', $this->organization_id);
            })
            ->where('type', 'approver');

        // Apply user-based filtering if table_type is user_based and user_id is provided
        if ($this->table_type == 'user_based' && $this->user_id) {
            // For user-based, only show approvals done by the specific user
            $query->where('creator_id', $this->user_id);
        }

        // Apply module filter if selected
        if ($this->selectedModule) {
            $query->where('approvable_type', $this->selectedModule);
        }

        // Apply date filters
        if ($this->startDate) {
            $query->whereDate('date_approved', '>=', Carbon::parse($this->startDate));
        }
        if ($this->endDate) {
            $query->whereDate('date_approved', '<=', Carbon::parse($this->endDate));
        }

        // Order by date approved (newest first) - matches Livewire
        $query->orderBy('date_approved', 'desc');

        // Get all records (no pagination for export)
        $approvables = $query->get();

        // Format each record
        $records = $approvables->map(function ($record) {
            $approvable = $record->approvable;

            if (!$approvable) {
                return null; // Skip if approvable is missing
            }

            // Get the amount field
            $amountField = $this->getAmountField($approvable);
            $amount = $amountField ? ($approvable->$amountField ?? 0) : 0;

            return (object)[
                'code' => $record->code,
                'module' => $this->getModuleDisplay($approvable),
                'module_code' => $approvable->code ?? 'N/A',
                'amount' => $amount,
                'approved_date' => $record->date_approved
                    ? Carbon::parse($record->date_approved)->format('M d Y')
                    : 'N/A',
                'approved_by' => $record->creator?->full_name ?? 'Missing User',
            ];
        })->filter(); // Remove null entries

        return $records;
    }

    public function view(): View
    {
        $records = $this->getRecords();

        return view('exports.core.approved-entries.approved-entries-export', [
            'records' => $records,
            'export_date' => now()->format('Y-m-d H:i:s'),
            'selectedModule' => $this->selectedModule,
            'dateRange' => $this->getDateRangeText(),
            'totalAmount' => $records->sum('amount')
        ]);
    }

    protected function getDateRangeText()
    {
        if ($this->startDate && $this->endDate) {
            return Carbon::parse($this->startDate)->format('M d, Y') . ' - ' .
                   Carbon::parse($this->endDate)->format('M d, Y');
        } elseif ($this->startDate) {
            return 'From ' . Carbon::parse($this->startDate)->format('M d, Y');
        } elseif ($this->endDate) {
            return 'Until ' . Carbon::parse($this->endDate)->format('M d, Y');
        }
        return 'All Time';
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT,
            'B' => NumberFormat::FORMAT_TEXT,
            'C' => NumberFormat::FORMAT_TEXT,
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'E' => NumberFormat::FORMAT_DATE_XLSX15,
            'F' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:F1')->getFont()->setBold(true);
        return [];
    }
}
