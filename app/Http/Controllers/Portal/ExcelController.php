<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Funds\FundAccount;
use App\Models\Funds\FundTransaction;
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
use Carbon\Carbon;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use Rap2hpoutre\FastExcel\SheetCollection;

class ExcelController extends Controller
{
    public function generateCashVouchers()
    {
        $organization = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }

        $cashVouchers = CashVoucher::query()->organizationWide();
        $cashVouchers = dateRangeSession($cashVouchers, 'date');

        $list = collect([]);
        $cashVouchers->chunk(1000, function ($cashVouchers) use (&$list) {
            foreach ($cashVouchers as $cv) {
                foreach ($cv->cashItems as $cvi) {
                    $records = [
                        'CAVID' => $cv->code,
                        'Date' => $cv->date ? date('m/d/Y', strtotime($cv->date)) : null,
                        'Company ID' => $cv->organization->code,
                        'Company Name' => $cv->organization->name,
                        'Status' => $cv->status,
                        'Address' => $cv->address ?? null,
                        'PRID' => $cv->paymentRequest ? $cv->paymentRequest->code : null,
                        'Payee' => $cv->payee->entry,
                        'Total Amount Requested' => $cv->total_amt,
                        'Receiver' => $cv->receiver ?? null,

                        'CAV Item Name' => $cvi->name,
                        'CAV Item Amount' => $cvi->amt,

                        'Creator' => $cv->creator->full_name,
                        'Date Drafted' => $cv->drafted_date ? date('m/d/Y H:i:s', strtotime($cv->drafted_date)) : null,
                        'Date Submitted' => $cv->submitted_date ? date('m/d/Y H:i:s', strtotime($cv->submitted_date)) : null,

                        'Form File' => $cv->hasFormFile() ? route('portal.media-files.retrieve', $cv->ff_uuid) : '',
                        'Created At' => date('m/d/Y H:i A', strtotime($cvi->created_at)),
                        'Last Update' => date('m/d/Y H:i A', strtotime($cvi->updated_at)),

                    ];
                    $list->push($records);
                }
            }
        });
        $date = ['Period', date('m/d/Y', strtotime($startdate)), date('m/d/Y', strtotime($enddate))];
        $list->push($date);

        // return (new FastExcel(generatorModel($cashVouchers, $headers, $list)))
        // ->download($organization->name . '-cav-report.xlsx');
        return (new FastExcel($list))->download($organization->name . '-cav-report.xlsx');
    }

    public function generateCheckVouchers()
    {
        $organization = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }

        $checkVouchers = CheckVoucher::query()->organizationWide()->with('checkItems');
        $checkVouchers = dateRangeSession($checkVouchers, 'date');

        $list = collect([]);
        $checkVouchers->chunk(1000, function ($checkVouchers) use (&$list) {
            foreach ($checkVouchers as $cv) {
                foreach ($cv->checkItems as $cvi) {
                    $records = [
                        'CHVID' => $cv->code,
                        'Date' => $cv->date ? date('m/d/Y', strtotime($cv->date)) : null,
                        'Company ID' => $cv->organization->code,
                        'Company Name' => $cv->organization->name,
                        'Status' => $cv->status,
                        'PRID' => $cv->paymentRequest ? $cv->paymentRequest->code : null,
                        'Payee' => $cv->payee->entry,
                        'Total Amount' => $cv->total_amt,
                        'Check Number' => $cv->check_num,
                        'Check Date' => $cv->check_date ? date('m/d/Y', strtotime($cv->check_date)) : null,
                        'Bank' => $cv->bank_id ? $cv->bank->name : null,
                        'Receiver' => $cv->receiver ?? null,

                        'CHV Item Name' => $cvi->name,
                        'CHV Item Amount' => $cvi->amt,

                        'Form File' => $cv->hasFormFile() ? route('portal.media-files.retrieve', $cv->ff_uuid) : '',
                        'Creator' => $cv->creator->full_name,
                        'Date Drafted' => $cv->drafted_date ? date('m/d/Y H:i:s', strtotime($cv->drafted_date)) : null,
                        'Date Submitted' => $cv->submitted_date ? date('m/d/Y H:i:s', strtotime($cv->submitted_date)) : null,

                        'Created At' => date('m/d/Y H:i A', strtotime($cvi->created_at)),
                        'Last Update' => date('m/d/Y H:i A', strtotime($cvi->updated_at)),

                    ];
                    $list->push($records);
                }
            }
        });
        $date = ['Period', date('m/d/Y', strtotime($startdate)), date('m/d/Y', strtotime($enddate))];
        $list->push($date);

        return (new FastExcel($list))->download($organization->name . '-chv-report.xlsx');
    }

    public function generatePettyCashVouchers()
    {
        $organization = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }

        $pettyCashVouchers = PettyCashVoucher::query()->organizationWide()->with('pettyCashItems');
        $pettyCashVouchers = dateRangeSession($pettyCashVouchers, 'date');

        $list = collect([]);
        $pettyCashVouchers->chunk(1000, function ($pettyCashVouchers) use (&$list) {
            foreach ($pettyCashVouchers as $pcv) {
                foreach ($pcv->pettyCashItems as $pcvi) {
                    $records = [
                        'PCVID' => $pcv->code,
                        'Date' => $pcv->date ? date('m/d/Y', strtotime($pcv->date)) : null,
                        'Company ID' => $pcv->organization->code,
                        'Company Name' => $pcv->organization->name,
                        'Status' => $pcv->status,
                        'PRID' => $pcv->paymentRequest ? $pcv->paymentRequest->code : null,
                        'Payee' => $pcv->payee->entry,
                        'Payor' => $pcv->payor,
                        'Total Amount' => $pcv->total_amt,

                        'PCV Item Name' => $pcvi->name,
                        'PCV Item Amount' => $pcvi->amt,

                        'Form File' => $pcv->hasFormFile() ? route('portal.media-files.retrieve', $pcv->ff_uuid) : '',
                        'Creator' => $pcv->creator->full_name,
                        'Date Drafted' => $pcv->drafted_date ? date('m/d/Y H:i:s', strtotime($pcv->drafted_date)) : null,
                        'Date Submitted' => $pcv->submitted_date ? date('m/d/Y H:i:s', strtotime($pcv->submitted_date)) : null,

                        'Created At' => date('m/d/Y H:i A', strtotime($pcvi->created_at)),
                        'Last Update' => date('m/d/Y H:i A', strtotime($pcvi->updated_at)),

                    ];
                    $list->push($records);
                }
            }
        });
        $date = ['Period', date('m/d/Y', strtotime($startdate)), date('m/d/Y', strtotime($enddate))];
        $list->push($date);

        return (new FastExcel($list))->download($organization->name . '-pcv-report.xlsx');
    }

    public function generateBudgetAllocation()
    {
        $organization = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }

        $allocations = BudgetAllocation::query()->organizationWide()->with('allocationItems');
        $allocations = dateRangeSession($allocations, 'request_date');

        $list = collect([]);
        $allocations->chunk(1000, function ($allocations) use (&$list) {
            foreach ($allocations as $record) {
                foreach ($record->allocationItems as $item) {
                    $records = [
                        'BAID' => $record->code,
                        'Date' => $record->request_date ? date('m/d/Y', strtotime($record->request_date)) : null,
                        'Company ID' => $record->organization->code,
                        'Company Name' => $record->organization->name,
                        'Status' => $record->status,
                        'requestor' => $record->requestor,
                        'purpose' => $record->purpose,
                        'payee' => $record->payee->entry,
                        'Project' => $record->project?->name,
                        'Total Amount' => $record->total_amt,
                        'Notes' => $record->notes,

                        'BAID Item Name' => $item->budget_item,
                        'BAID Item Amount' => $item->budget_amt,

                        'Form File' => $record->hasFormFile() ? route('portal.media-files.retrieve', $record->ff_uuid) : '',
                        'Creator' => $record->creator->full_name,
                        'Date Drafted' => $record->drafted_date ? date('m/d/Y H:i:s', strtotime($record->drafted_date)) : null,
                        'Date Submitted' => $record->submitted_date ? date('m/d/Y H:i:s', strtotime($record->submitted_date)) : null,

                        'Created At' => date('m/d/Y H:i A', strtotime($item->created_at)),
                        'Last Update' => date('m/d/Y H:i A', strtotime($item->updated_at)),

                    ];
                    $list->push($records);
                }
            }
        });

        $date = ['Period', date('m/d/Y', strtotime($startdate)), date('m/d/Y', strtotime($enddate))];
        $list->push($date);

        return (new FastExcel($list))->download($organization->name . '-budget-report.xlsx');
    }

    public function generateTelexVouchers()
    {
        $organization = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }

        $telexVouchers = TelexVoucher::query()->organizationWide();
        $telexVouchers = dateRangeSession($telexVouchers, 'date');

        $list = collect([]);
        $telexVouchers->chunk(1000, function ($telexVouchers) use (&$list) {
            foreach ($telexVouchers as $cv) {
                foreach ($cv->telexItems as $cvi) {
                    $records = [
                        'TVID' => $cv->code,
                        'Date' => $cv->date ? date('m/d/Y', strtotime($cv->date)) : null,
                        'Company ID' => $cv->organization->code,
                        'Company Name' => $cv->organization->name,
                        'Status' => $cv->status,
                        'Address' => $cv->address ?? null,
                        'PRID' => $cv->paymentRequest ? $cv->paymentRequest->code : null,
                        'Payee' => $cv->payee->entry,
                        'Total Amount Requested' => $cv->total_amt,
                        'Receiver' => $cv->receiver ?? null,

                        'TV Item Name' => $cvi->name,
                        'TV Item Amount' => $cvi->amt,

                        'Creator' => $cv->creator->full_name,
                        'Date Drafted' => $cv->drafted_date ? date('m/d/Y H:i:s', strtotime($cv->drafted_date)) : null,
                        'Date Submitted' => $cv->submitted_date ? date('m/d/Y H:i:s', strtotime($cv->submitted_date)) : null,

                        'Form File' => $cv->hasFormFile() ? route('portal.media-files.retrieve', $cv->ff_uuid) : '',
                        'Created At' => date('m/d/Y H:i A', strtotime($cvi->created_at)),
                        'Last Update' => date('m/d/Y H:i A', strtotime($cvi->updated_at)),

                    ];
                    $list->push($records);
                }
            }
        });
        $date = ['Period', date('m/d/Y', strtotime($startdate)), date('m/d/Y', strtotime($enddate))];
        $list->push($date);

        return (new FastExcel($list))->download($organization->name . '-telex-report.xlsx');
    }

    public function generateLiquidation()
    {
        $organization = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth('m/d/Y');
            $enddate = Carbon::now()->endOfMonth('m/d/Y');
        }

        $liquidations = session('liquidations');

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = '2019-01-01';
            $enddate = '2022-12-01';
        }

        $list = collect([]);
        foreach ($liquidations as $lq) {
            $advanceEntry = $lq->cashAdvance;
            $records = [
                'CAID' => $advanceEntry->code,
                'Status' => $advanceEntry->status,
                'Budget Amount' => $advanceEntry->budget_amt,
                'Actual Amount' => $advanceEntry->actual_amt ? $advanceEntry->actual_amt : '-',
                'Requestor'=> $advanceEntry->requestor ?? '-',
                'Purpose'=> $advanceEntry->purpose ?? '-',
                'Variance'=> $advanceEntry->variance ?? '-',
                'Variance Value'=> $advanceEntry->variance_value ?? '-',
                'Payment Request'=> $advanceEntry->paymentRequest ? $advanceEntry->paymentRequest->code : '-',
                'Created At'=> $advanceEntry->created_at,
                'SD ID'=> $lq->id ?? '-',
                'Liquidation Date'=> $lq->date ?? '-',
                'Budget Item'=> $lq->budget_item ?? '-',
                'Liquidation Budget'=> $lq->budget_amt ?? '-',
                'Liquidation Actual'=> $lq->actual_amt ? $lq->actual_amt : '-',
                'Supplier'=> $lq->supplier ?? '-',
                'Reference No.'=> $lq->ref_no ?? '-',
                'Item Purpose'=> $lq->purpose ?? '-',
                'Attachment'=> $lq->uuid ? route('portal.liquidations.retrieve', $lq->uuid) : '-',
            ];
            $list->push($records);
        }
        $date = ['Period', date('m/d/Y', strtotime($startdate)), date('m/d/Y', strtotime($enddate))];
        $list->push($date);

        return (new FastExcel($list))->download('calf-report.xlsx');
    }

    public function genLiquidationCsv()
    {
        $tasks = session('tasks');
        $total_hrs = session('total_hrs');
        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth('m/d/Y');
            $enddate = Carbon::now()->endOfMonth('m/d/Y');
        }
        $list = collect([]);
        foreach ($tasks as $task) {
            $records = [
                'Task' => $task->description,
                'Budget Hours' => $task->budget_hrs ?? '0.00',
                'Total Hours'=> $task->timesheets->sum('total_hrs'),
                'Status'=> $task->status,
                'Created' => $task->created_at,
            ];
            $list->push($records);
        }
        $total = ['Sum of Total Hours', $total_hrs];
        $date = ['Period', $startdate->format('m/d/Y'), $enddate->format('m/d/Y')];
        $list->push($total);
        $list->push($date);

        return (new FastExcel($list))->download('personal-report.csv');
    }

    public function generateBankTrans(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string',
        ]);
        $organization = auser()->organization;
        $xyear = session('xyear');
        $bank_account_id = session('bank_account_id');

        $bankTrans = BankTransaction::query()->organizationWide();
        $bankTrans->where('bank_account_id', $bank_account_id);
        $bankTrans->whereYear('date', $xyear);

        $list = collect([]);
        $bankAccount = BankAccount::find($bank_account_id);
        $bankTrans->chunk(1000, function ($bankTrans) use (&$list) {
            foreach ($bankTrans as $record) {
                $recordx = [
                    'Bank Account' => $record->bankAccount->bank_filter,
                    'Bank Code' => $record->code,
                    'Transaction Date' => date('m/d/Y', strtotime($record->date)),
                    'Description' => $record->desc,
                    'Withdrawal' => $record->withdrawal ?? null,
                    'Deposit' => $record->deposit ?? null,
                    'VAT Input' => $record->vat_input ?? null,
                    'VAT Output' => $record->vat_output ?? null,
                    'Reference' => $record->reference ?? null,
                    'Remarks' => $record->remarks ?? null,
                    'Source Doc' => $record->attachments()->first()?->attachment ?? '',
                    'Balance' => $record->balance ?? null,
                ];
                $list->push($recordx);
            }
            //}
        });
        $year = ['Period Year:', $xyear];
        $list->push($year);

        // return (new FastExcel($list))->download($bankAccount->bank_filter . 'bank-transactions-report.xlsx');
        return (new FastExcel($list))->download($request->file_name . '.xlsx');
        // (new FastExcel(bankTransactionGenerators()))->export($request->file_name . '.xlsx');
    }

    public function generateFundTrans()
    {
        $organization = auser()->organization;
        $xyear = session('xyear');
        $fund_account_id = session('fund_account_id');

        $fundTrans = FundTransaction::query()->organizationWide();
        $fundTrans->where('fund_account_id', $fund_account_id);
        $fundTrans->whereYear('date', $xyear);

        $list = collect([]);
        $fundAccount = FundAccount::find($fund_account_id);
        $fundTrans->chunk(1000, function ($fundTrans) use (&$list) {
            foreach ($fundTrans as $record) {
                $recordx = [
                    'Fund Account' => $record->fundAccount->label,
                    'Fund Code' => $record->code,
                    'Transaction Date' => date('m/d/Y', strtotime($record->date)),
                    'Description' => $record->desc,
                    'Withdrawal' => $record->withdrawal ?? null,
                    'Deposit' => $record->deposit ?? null,
                    'VAT Input' => $record->vat_input ?? null,
                    'VAT Output' => $record->vat_output ?? null,
                    'Reference' => $record->reference,
                    'Remarks' => $record->remarks,
                    'Source Doc' => $record->attachments()->first()->attachment,
                    'Balance' => $record->balance ?? null,
                ];
                $list->push($recordx);
            }
            //}
        });
        $year = ['Period Year:', $xyear];
        $list->push($year);

        return (new FastExcel($list))->download($fundAccount->label . 'fund-transactions-report.xlsx');
    }

    public function generateBankAccounts()
    {
        $organization = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = '2019-01-01';
            $enddate = '2022-12-01';
        }

        $bankAccounts = BankAccount::query()->organizationWide();

        $list = collect([]);

        $bankAccounts->chunk(1000, function ($bankAccounts) use (&$list) {
            foreach ($bankAccounts as $record) {
                $recordx = [
                    'Bank' => $record->bank->name,
                    'Account Number' => $record->bank_filter,
                    'Routing Number' => $record->routing_number,
                    'Account Type' => $record->accountType->name,
                    'Label' => $record->label,
                    'Currency' => $record->currency->country_symbol,
                    'Balance' => decimy($record->current_balance),
                ];
                $list->push($recordx);
            }
        });

        return (new FastExcel($list))->download($organization->name . '-bank-accounts-report.xlsx');
    }
}
