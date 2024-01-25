<?php

namespace App\Http\Controllers\Funding;

use App\Http\Controllers\Controller;
use App\Http\Requests\FundTransactionStoreRequest;
use App\Http\Requests\FundTransactionUpdateRequest;
use App\Models\Funds\FundAccount;
use App\Models\Funds\FundBalance;
use App\Models\Funds\FundStatement;
use App\Models\Funds\FundTransaction;
use App\Models\MediaFile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Rap2hpoutre\FastExcel\FastExcel;
use Storage;

class FundTransactionController extends Controller
{
    public function index(Request $request, $cipher = null)
    {
        $this->authorize('view-any', FundTransaction::class);
        $organization = auser()->organization;
        if ($cipher != null) {
            $fundAcct = FundAccount::find(decrypt($cipher));
        } else {
            $fundAcct = FundAccount::organizationWide()->latest()->first();
        }

        if (!$fundAcct) {
            return redirect()
                ->route(userside() . '.fund-accounts.index')
                ->withInfo('Please create Fund Account first..');
        }

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => $organization->name],
            ['link' => route(userside() . '.fund-accounts.index'), 'name' => 'Funds Accounts'],
            ['name' => $fundAcct?->fund_filter],
        ];

        $fundAcctId = $fundAcct->id;
        $year = $request->query('year') ?? date('Y');

        session()->forget(['fund_account_id', 'xyear']);
        session()->put('fund_account_id', $fundAcctId);
        session()->put('xyear', $year);

        $acctDate = null;
        $acctBalance = null;
        if ($fundAcct) {
            $acctDate = $fundAcct->beginning_entry?->date;
            $acctBalance = $fundAcct->beginning_entry?->balance;

            if ($fundAcct->balances && $fundAcct->balances->count() > 1) {
                $acctDate = $fundAcct->latest_entry?->date;
                $acctBalance = $fundAcct->latest_entry?->balance;
            }
        }

        $fundAccounts = FundAccount::organizationWide()->get();

        $search = $request->get('search', '');
        $perPage = $request->get('perPage', 20);
        $fundTransactions = FundTransaction::query()
            ->organizationWide()
            ->whereFundAccountId($fundAcctId)
            ->whereYear('date', $year)
            ->when($request->get('startDate') && $request->get('endDate'), function ($q) use ($request) {
                $startDate = Carbon::parse($request->get('startDate'))->format('Y-m-d');
                $endDate = Carbon::parse($request->get('endDate'))->format('Y-m-d');
                $q->whereBetween('date', [$startDate, $endDate]);
            })
            ->search($search)
            ->orderBy('date', 'desc')
            ->orderBy('level', 'desc')
            ->paginate($perPage)
            ->withQueryString();
        $fundTransactions->setCollection($fundTransactions->groupBy('viewDate'));

        if ($request->ajax()) {
            return view('funding.fund-transactions.table', ['fundTransactions' => $fundTransactions]);
        }

        return view(
            'funding.fund-transactions.index',
            compact('breadcrumbs', 'organization', 'fundAccounts', 'fundAcct', 'acctDate', 'acctBalance', 'year', 'fundTransactions')
        );
    }

    public function store(FundTransactionStoreRequest $request)
    {
        $this->authorize('create', FundTransaction::class);

        $validated = $request->validated();
        $organization = auser()->organization;
        $fundAcctId = $request->fund_account_id;

        $beginningEntry = FundBalance::accountWide($fundAcctId)->whereStatus('beginning')->first();
        $runningEntry = FundBalance::accountWide($fundAcctId)
            ->dateWide($request->date) //get runing entry by date
            ->whereStatus('running')->latest()->first();
        $confirmedEntry = FundBalance::accountWide($fundAcctId)
            ->dateWide($request->date) //get runing entry by date
            ->whereStatus('confirmed')->latest()->first();

        $requestDate = Carbon::parse($request->date);
        if ($confirmedEntry) {
            //case: balance for date has been confirmed, abort new transaction entry for this date
            return redirect()->back()
                    ->withDanger('Cannot create entry when entered date has confirmed balance already.');
        }

        if ($beginningEntry) {
            $beginningDate = Carbon::parse($beginningEntry->date);
            //case: request date should be greater than or equal to beginning balance date
            if ($beginningDate > $requestDate) {
                return redirect()->back()
                    ->withDanger('Cannot create entry when entered date is less than beginning balance date');
            }
            //case: transaction type is withdrawal and balance is zero
            if ($request->txntype == 'withdrawal' && $beginningEntry->balance == 0) {
                return redirect()->back()
                    ->withDanger('Cannot create withdraw entry when beginning balance is 0.00');
            }
            //case: craete first running entry when there is none
            if (!$runningEntry) {
                FundBalance::create([
                    'organization_id' => $organization->id,
                    'fund_account_id' => $fundAcctId,
                    'date' => $request->date,
                    'balance' => $request->balance,
                    'status' => 'running',
                    'remarks' => 'Running Balance',
                ]);
            }
        } else {
            return redirect()->back()
                ->withDanger('Cannot create entry when beginning balance date is invalid.');
        }

        if ($runningEntry) {
            //case: transaction type is withdrawal and balance is zero
            if ($request->txntype == 'withdrawal' && $runningEntry->balance == 0) {
                return redirect()->back()
                    ->withDanger('Cannot create withdraw entry when running balance is 0.00');
            }
            //case: when there is latest running entry, update it
            $runningEntry->balance = $request->balance;
            $runningEntry->save();
        }

        $ft = new FundTransaction();
        $ft->organization_id = auser()->active_organization_id;
        $ft->fund_account_id = $fundAcctId;
        $ft->date = $request->date;
        $ft->desc = $request->desc;
        $ft->withdrawal = $request->withdrawal;
        $ft->deposit = $request->deposit;
        $ft->vat_input = $request->vat_input;
        $ft->vat_output = $request->vat_output;
        $ft->remarks = $request->remarks;
        $ft->balance = $request->balance;
        $ft->reference = $request->reference;
        $ft->creator_id = auser()->id;

        $ft->save();
        if (request()->hasFile('source_doc')) {
            foreach ($request->file('source_doc') as $file) {
                $uuid = Str::uuid();
                $btsd = $ft->attachments()->whereType('ff')->first();
                if ($btsd && sftpFileExists($btsd->attachment)) {
                    deleteSftpFile($btsd->attachment);
                }
                $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
                $filename = $organization->code . '/source-docs/ff/' . $basicName;
                $path = $filename;
                storeSftpFile($path, $file);

                $media = new MediaFile([
                    'name' => $basicName,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                    'creator_id' => auser()->id,
                ]);
                $ft->source_doc = $path;
                $ft->attachments()->save($media);
            }
        }

        return redirect()->back()
            ->withSuccess('Successfully Created Fund Transaction and updated fund balance for ' . date('F j, Y', strtotime($request->date)));
    }

    public function edit($cipher)
    {
        $ba = FundTransaction::whereCode(decrypt($cipher))->first();

        return response()->json($ba);
    }

    public function update(FundTransactionUpdateRequest $request, $cipher)
    {
        $this->authorize('update', FundTransaction::class);

        $validated = $request->validated();
        $organization = auser()->organization;
        $fundAcctId = $request->fund_account_id;
        $decipher = decrypt($cipher);
        $ft = FundTransaction::organizationWide()->where('code', $decipher)->first();

        $ft->update($validated);
        if (request()->hasFile('source_doc')) {
            foreach ($request->file('source_doc') as $file) {
                $uuid = Str::uuid();
                $btsd = $ft->attachments()->whereType('ff')->first();
                if ($btsd && sftpFileExists($btsd->attachment)) {
                    deleteSftpFile($btsd->attachment);
                }
                $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
                $filename = $organization->code . '/source-docs/ff/' . $basicName;
                $path = $filename;
                storeSftpFile($path, $file);

                $media = new MediaFile([
                    'name' => $basicName,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                    'creator_id' => auser()->id,
                ]);
                $ft->source_doc = $path;
                $ft->attachments()->save($media);
            }
        }

        $fb = FundBalance::accountWide($request->fund_account_id)
            ->dateWide($request->date)->latest()->first();
        $fb->balance = $request->balance;
        $fb->save();

        return redirect()->route(userside() . '.fund-transactions.index')
            ->withSuccess('Successfully Updated Fund Transaction');
    }

    public function destroy($id)
    {
        $this->authorize('delete', FundTransaction::class);

        FundTransaction::findOrFail($id)->delete();

        return redirect()->route(userside() . '.fund-transactions.index')->with('success', 'Successfully Deleted Fund Transaction');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', FundTransaction::class);

        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to approve.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $bts = FundTransaction::find($bulkids);

        foreach ($bts as $bt) {
            $bt->delete();
        }

        return redirect()->route(userside() . '.fund-transactions.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function fetch(Request $request)
    {
        $limit = $request->input('length');
        $start = $request->input('start');
        $search = $request->input('search.value');
        $recordTotal = FundTransaction::all()->count();
        $totalFiltered = $recordTotal;
        $fund_account_id = $request->input('xfund_account_id');
        $xyear = $request->input('xyear');

        $fundTrans = FundTransaction::query();
        if (empty($search)) {
            $fundTrans->limit($limit);
        } else {
            $fundTrans->search($search)
                      ->offset($start)
                      ->limit($limit);
        }

        $fundAccount = FundAccount::find($fund_account_id);
        if ($fund_account_id) {
            $fundTrans->where('fund_account_id', $fund_account_id);
            $request->session()->put('fund_account_id', $fund_account_id);
        }
        if ($xyear) {
            $fundTrans->whereYear('date', $xyear);
            $request->session()->put('xyear', $xyear);
        }
        $fundTrans = $fundTrans->get();

        $data = [];
        if (!empty($fundTrans)) {
            foreach ($fundTrans as $fundTran) {
                $dataItem['id'] = $fundTran->id;
                $dataItem['code'] = $fundTran->code;
                $dataItem['date'] = date('Y-m-d', strtotime($fundTran->date));
                $dataItem['desc'] = $fundTran->desc;
                $dataItem['withdrawal'] = emptyFlag($fundTran->withdrawal) ? null : format2Dec($fundTran->withdrawal);
                $dataItem['deposit'] = emptyFlag($fundTran->deposit) ? null : format2Dec($fundTran->deposit);
                $dataItem['balance'] = format2Dec($fundTran->balance);
                $dataItem['remarks'] = $fundTran->remarks;
                $dataItem['reference'] = $fundTran->reference;
                $dataItem['fund_account_id'] = $fundTran->fund_account_id;
                $dataItem['source_doc'] = $fundTran->attachments()->first() ?? 'None';
                $dataItem['vat_input'] = format2Dec($fundTran->vat_input);
                $dataItem['vat_output'] = format2Dec($fundTran->vat_output);
                $dataItem['confirmed_beb'] = $fundTran->confirmedBeb();
                $dataItem['with_fund_statement'] = $fundTran->hasFundStatement();
                $dataItem['fund_statement_file'] = $fundTran->hasFundStatementFile();
                $dataItem['created_at'] = $fundTran->created_at?->diffForHumans();
                $dataItem['vaultInCode'] = $fundTran->vaultInCode;
                $data[] = $dataItem;
            }
        }

        if ($data) {
            return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => intval($recordTotal),
            'recordsFiltered' => intval($totalFiltered),
            'code' => 200,
            'data' => $data,
            ]);
        } else {
            return response()->json([
            'message' => 'Empty records received..',
            'recordsTotal' => intval(0),
            'recordsFiltered' => intval(0),
            'code' => 500,
            'data' => [],
            ]);
        }
    }

    public function uploadStatement(Request $request, $id)
    {
        $this->authorize('update', FundTransaction::class);

        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:jpg,jpeg,png,pdf,docs,txt',
        ]);

        DB::beginTransaction();
        try {
            $group = date('Y-m-d', strtotime($request->group_date));
            $bt = FundTransaction::where('fund_account_id', $id)
                ->where('date', $group)
                ->lockForUpdate()
                ->firstOrFail();

            if ($bt) {
                $uuid = Str::uuid();
                $bs = new FundStatement();
                $bs->date = $group;
                $bs->ref = $request->ref;
                $bs->description = $request->description;
                $bs->remarks = $request->remarks;
                $bs->fund_account_id = $id;
                $bs->save();

                if (request()->hasFile('entity_upload_file')) {
                    $file = request()->file('entity_upload_file');
                    $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
                    $filename = $bt->organization->code . '/fund-transactions/ff/' . $basicName;
                    $path = $filename;
                    storeSftpFile($path, $file);

                    $media = new MediaFile([
                        'name' => $basicName,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'sf',
                        'creator_id' => auser()->id,
                    ]);
                    $bs->attachments()->save($media);
                }
                DB::commit();

                return response()->json(['status'=>'success']);
            }
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json($e);
        }
    }

    public function multipleUpload(Request $request, $id)
    {
        $this->authorize('update', FundTransaction::class);

        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);

        DB::beginTransaction();
        try {
            $ranges = explode(' - ', $request->group_date2);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);

            $bts = FundTransaction::where('fund_account_id', 1)
                ->whereBetween('date', [$startdate->startOfDay(), $enddate->endOfDay()])
                ->get()
                ->groupBy(function ($statement) {
                    return Carbon::parse($statement->date)->format('Y-m-d');
                });

            foreach ($bts as $key => $rows) {
                foreach ($rows as $bt) {
                    if ($bt->hasFundStatement) {
                        continue;
                    }
                }
                $uuid = Str::uuid();
                $bs = new FundStatement();
                $bs->date = $key;
                $bs->ref = $request->ref2;
                $bs->description = $request->description2;
                $bs->remarks = $request->remarks2;
                $bs->fund_account_id = $id;
                $bs->save();
                if (request()->hasFile('entity_upload_file')) {
                    $file = request()->file('entity_upload_file');
                    $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
                    $filename = $bt->organization->code . '/source-docs/ff/' . $basicName;
                    $path = $filename;
                    storeSftpFile($path, $file);

                    $media = new MediaFile([
                        'name' => $basicName,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'sf',
                        'creator_id' => auser()->id,
                    ]);
                    $bs->attachments()->save($media);
                }
            }
            DB::commit();

            return response()->json(['status'=>'success']);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json($e);
        }
    }

    public function fetchBalanceHistory(Request $request)
    {
        $balances = FundBalance::accountWide($request->fund_account_id)
            ->get()
            ->groupBy(function ($balance) {
                return $balance->date;
            })->reverse();

        $list = [];
        foreach ($balances as $key => $records) {
            foreach ($records as $record) {
                $list[$key][] = [
                    'date' => $record->date,
                    'balance' => $record->balance,
                    'status' => $record->status,
                ];
            }
        }
        $grouped = collect($list);

        return response()->json(['grouped'=>$grouped]);
    }

    public function fetchFundStatement(Request $request)
    {
        $xyear = $request->input('xyear');
        $statements = FundStatement::where('fund_account_id', $request->fund_account_id)
            ->whereHas('attachments')
            ->whereYear('date', $xyear)
            ->with('attachments')
            ->get()
            ->groupBy(function ($statement) {
                return $statement->date;
            });

        $list = [];
        foreach ($statements as $key => $records) {
            foreach ($records as $record) {
                foreach ($record->attachments as $media) {
                    $list[$key][] = [
                        'filename' => $media->name,
                        'uuid' => $media->uuid,
                    ];
                }
            }
        }
        $grouped = collect($list);

        return response()->json(['grouped'=>$grouped]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'importfile' => 'required|file|mimes:xlsx',
            'fund_account_id' => 'required|string',
        ]);

        if ($request->hasFile('importfile')) {
            $file = $request->file('importfile');
            $filePath = $file->path();
            $headers = (new FastExcel)->sheet(1)->import($filePath)->first();

            $requiredHeaders = ['Fund Code', 'Transaction Date', 'Description', 'Deposit', 'Withdrawal', 'Balance', 'Remarks', 'Reference', 'Source Doc', 'VAT Input', 'VAT Output'];

            $missingHeaders = array_diff($requiredHeaders, array_keys($headers));

            if (count($missingHeaders) > 0) {
                session()->flash('danger', 'Invalid file format. Missing headers: ' . implode(', ', $missingHeaders));

                return redirect()->back();
            }

            $fundAccount = FundAccount::find(decrypt($request->fund_account_id));
            $fundTransaction = (new FastExcel())->sheet(1)->import($file, function ($line) use ($fundAccount) {
                if (isset($line['Fund Account']) && $line['Fund Account'] !== $fundAccount->label) {
                    return; // Skip this row (ignore it)
                }
                $fundTransaction = FundTransaction::organizationWide()
                    ->where('code', '=', $line['Fund Code'])->first();
                if ($fundTransaction) {
                    $fundTransaction->organization_id = auser()->active_organization_id;
                    $fundTransaction->code = $line['Fund Code'];
                    $fundTransaction->date = $line['Transaction Date'];
                    $fundTransaction->desc = $line['Description'];
                    $fundTransaction->withdrawal = intval($line['Withdrawal']) ?? null;
                    $fundTransaction->deposit = intval($line['Deposit']) ?? null;
                    $fundTransaction->balance = $line['Balance'];
                    $fundTransaction->vat_input = $line['VAT Input'];
                    $fundTransaction->vat_output = $line['VAT Output'];
                    $fundTransaction->remarks = $line['Remarks'];
                    $fundTransaction->reference = $line['Reference'];
                    $fundTransaction->fund_account_id = $fundTransaction->fund_account_id;
                    $fundTransaction->source_doc = $line['Source Doc'];
                    $fundTransaction->creator_id = auser()->id; // System Administrator
                    $fundTransaction->save();
                } else {
                    $fundTransaction = FundTransaction::create([
                        'organization_id' => auser()->active_organization_id,
                        'code' => $line['Fund Code'],
                        'date' => $line['Transaction Date'],
                        'desc' => $line['Description'],
                        'withdrawal' => intval($line['Withdrawal']) ?? null,
                        'deposit' => intval($line['Deposit']) ?? null,
                        'balance' => $line['Balance'],
                        'vat_input' => $line['VAT Input'],
                        'vat_output' => $line['VAT Output'],
                        'remarks' => $line['Remarks'],
                        'reference' => $line['Reference'],
                        'fund_account_id' => $fundAccount->id,
                        'source_doc' => $line['Source Doc'],
                        'creator_id' => 1, // System Administrator
                    ]);
                }
                if ($line['Source Doc'] && Storage::disk()->exists($line['Source Doc'])) {
                    $uuid = Str::uuid();
                    // Extract the path
                    $path = substr($line['Source Doc'], 12, $lastSlashPos - 12);
                    // Assuming 'attachments/' has a fixed length of 12 characters
                    if ($fundTransaction->attachments()->first()->attachment === $line['Source Doc']) {
                        $fundTransaction->attachments()->where('attachment', $line['Source Doc'])->delete();
                    }
                    $media = new MediaFile([
                        'name' => $path,
                        'uuid' => $uuid,
                        'attachment' => $line['Source Doc'],
                        'type' => 'ff',
                        'creator_id' => auser()->id,
                    ]);
                    $fundTransaction->attachments()->save($media);
                }

                return $fundTransaction;
            });

            session()->flash('success', 'Fund Transaction data has been imported! Existing entries were updated!');

            return redirect()->route(userside() . '.fund-transactions.index', $request->fund_account_id);
        }
    }
}
