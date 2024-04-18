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
