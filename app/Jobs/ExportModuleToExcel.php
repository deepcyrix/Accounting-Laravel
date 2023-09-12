<?php

namespace App\Jobs;

use App\Models\ExportRequest;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\SalesOrder;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\TelexVoucher;
use App\Notifications\JobExceptionNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Rap2hpoutre\FastExcel\FastExcel;

class ExportModuleToExcel implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $exportRequest;
    protected $module;
    protected $excelFilePath;

    public function __construct(ExportRequest $exportRequest, $module)
    {
        $this->exportRequest = $exportRequest;
        $this->module = $module;
    }

    public function handle()
    {
        try {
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
                'telex-vouchers' => TelexVoucher::class,
            ];
            $invoiceModules = [
                'sales-invoices' => 'sales-invoices',
                'service-invoices' => 'service-invoices',
                'progress-billing-invoices' => 'progress-billing-invoices',
            ];

            $orderModules = [
                'job-orders' => 'job-orders',
                'sales-orders' => 'sales-orders',
            ];

            $start_date = $this->exportRequest->start_date;
            $end_date = $this->exportRequest->end_date;
            $module = $this->module;

            switch ($module) {
                case 'job-orders':
                case 'sales-orders':
                    $category = $orderModules[$module];
                    $data = SalesOrder::organizationWide()
                        ->categoryWide($category)
                        ->rangeWide($start_date, $end_date)
                        ->get();
                    break;
                case 'sales-invoices':
                case 'service-invoices':
                case 'progress-billing-invoices':
                    $category = $invoiceModules[$module];
                    $data = Invoice::organizationWide()
                        ->categoryWide($category)
                        ->rangeWide($start_date, $end_date)
                        ->get();
                    break;
                default:
                    $modelClass = $includedModels[$module];
                    $data = $modelClass::whereBetween('created_at', [$start_date, $end_date])->get();
                    break;
            }

            $excelFileName = $this->module . '_' . now()->format('YmdHis') . '.xlsx';

            $directoryPath = storage_path('exports');
            if (!File::exists($directoryPath)) {
                File::makeDirectory($directoryPath, 0755, true);
            }

            $excelFilePath = storage_path('exports/' . $excelFileName);

            (new FastExcel($data))->export($excelFilePath);
            $this->excelFilePath = $excelFilePath;
        } catch (\Exception $e) {
            \Log::error('Error during export: ' . $e->getMessage());
            $this->exportRequest->user->notify(new JobExceptionNotification($e, auser()));
        }
    }

    public function getExcelFilePath()
    {
        return $this->excelFilePath;
    }
}
