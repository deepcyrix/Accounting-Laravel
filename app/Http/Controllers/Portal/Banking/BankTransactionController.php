<?php

namespace App\Http\Controllers\Portal\Banking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\BankTransactionStoreRequest;
use App\Http\Requests\Portal\BankTransactionUpdateRequest;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankStatement;
use App\Models\Banking\BankTransaction;
use App\Models\MediaFile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Rap2hpoutre\FastExcel\FastExcel;
use Storage;

class BankTransactionController extends Controller
{
    public function index()
    {
        $this->authorize('view-any', BankTransaction::class);

        return redirect()->route('portal.bank-transactions.show', vaultin(BankAccount::organizationWide()->active()->latest()->first()->id));
    }

    public function show(Request $request, $id)
    {
        $this->authorize('view-any', BankTransaction::class);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => $organization->name],
            ['link' => '/portal/banking/bank-accounts', 'name' => 'Banks Accounts'],
            ['name' => 'Bank Transactions'],
        ];

        $latestAcct = BankAccount::organizationWide()->whereId(vaultout($id))->first();

        if (!$latestAcct) {
            return redirect()->route('portal.bank-accounts.index')
            ->with('info', 'Please create Bank Account first..');
        }

        if ($latestAcct->balances && $latestAcct->balances->count() > 1) {
            $acctDate = $latestAcct->latest_entry->date;
            $acctBalance = $latestAcct->latest_entry->balance;
        } else {
            $acctDate = $latestAcct->beginning_entry->date;
            $acctBalance = $latestAcct->beginning_entry->balance;
        }

        $bankAcctId = $latestAcct->id;
        $year = date('Y');

        $bankAccounts = BankAccount::organizationWide()->active()->get();

        $search = $request->get('search', '');
        $perPage = $request->get('perPage', 20);
        $transactions = BankTransaction::query()
            ->organizationWide()
            ->whereBankAccountId($bankAcctId)
            ->search($search)
            ->orderBy('date')
            ->paginate($perPage)
            ->withQueryString();
            $transactions->setCollection($transactions->groupBy('viewDate'));

        if($request->ajax()) {
            return view('portal.banking.transactions.table', ['transactions' => $transactions]);
        }

        return view(
            'portal.banking.transactions.index',
            compact('breadcrumbs', 'organization', 'bankAccounts', 'latestAcct', 'acctDate', 'acctBalance', 'year', 'transactions')
        );
    }

    public function store(BankTransactionStoreRequest $request)
    {
        $validated = $request->validated();
        $organization = auser()->organization;
        $bankAcctId = $request->bank_account_id;

        $beginningEntry = BankBalance::accountWide($bankAcctId)->whereStatus('beginning')->first();
        $runningEntry = BankBalance::accountWide($bankAcctId)
            ->dateWide($request->date) //get runing entry by date
            ->whereStatus('running')->latest()->first();
        $confirmedEntry = BankBalance::accountWide($bankAcctId)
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
            //case: create first running entry when there is none
            if (!$runningEntry) {
                BankBalance::create([
                    'organization_id' => $organization->id,
                    'bank_account_id' => $bankAcctId,
                    'date' => $request->date,
                    'balance' => $request->balance,
                    'status' => 'running',
                    'remarks' => 'Running Balance',
                ]);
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
        } else {
            return redirect()->back()
                ->withDanger('Cannot create entry when beginning balance date is invalid.');
        }

        $bt = new BankTransaction();
        $bt->organization_id = auser()->active_organization_id;
        $bt->bank_account_id = $bankAcctId;
        $bt->date = $request->date;
        $bt->desc = $request->desc;
        $bt->withdrawal = $request->withdrawal;
        $bt->deposit = $request->deposit;
        $bt->vat_input = $request->vat_input;
        $bt->vat_output = $request->vat_output;
        $bt->remarks = $request->remarks;
        $bt->balance = $request->balance;
        $bt->reference = $request->reference;
        $bt->creator_id = auser()->id;

        $bt->save();
        if (request()->hasFile('source_doc')) {
            foreach ($request->file('source_doc') as $file) {
                $uuid = Str::uuid();
                $btsd = $bt->attachments()->whereType('ff')->first();
                if ($btsd && Storage::disk('attachments')->exists($btsd->attachment)) {
                    Storage::disk('attachments')->delete($btsd->attachment);
                }

                $filename = $organization->code . '/source-docs/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('attachments', $path);
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                    'creator_id' => auser()->id,
                ]);
                $bt->source_doc = $path;
                $bt->save();
                $bt->attachments()->save($media);
            }
        }

        return redirect()->back()
            ->withSuccess('Successfully Created Bank Transaction and updated bank balance for ' . date('F j, Y', strtotime($request->date)));
    }

    public function edit($cipher)
    {
        $ba = BankTransaction::whereCode(vaultout($cipher))->first();

        return response()->json($ba);
    }

    public function update(BankTransactionUpdateRequest $request, $cipher)
    {
        $this->authorize('update', BankTransaction::class);

        $validated = $request->validated();
        $organization = auser()->organization;
        $decipher = vaultout($cipher);
        $bt = BankTransaction::organizationWide()->where('code', $decipher)->first();

        $bt->update($validated);
        if (request()->hasFile('source_doc')) {
            foreach ($request->file('source_doc') as $file) {
                $uuid = Str::uuid();
                $btsd = $bt->attachments()->whereType('ff')->first();
                if ($btsd && Storage::disk('attachments')->exists($btsd->attachment)) {
                    Storage::disk('attachments')->delete($btsd->attachment);
                }
                $filename = $organization->code . '/source-docs/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('attachments', $path);
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                    'creator_id' => auser()->id,
                ]);
                $bt->source_doc = $path;
                $bt->attachments()->save($media);
            }
        }

        $bb = BankBalance::accountWide($request->bank_account_id)
            ->dateWide($request->date)->latest()->first();
        $bb->balance = $request->balance;
        $bb->save();

        return redirect()->route('portal.bank-transactions.index')
            ->withSuccess('Successfully Updated Bank Transaction');
    }

    public function destroy($id)
    {
        $this->authorize('delete', BankTransaction::class);

        $bt = BankTransaction::find($id);
        $confirmedEntry = BankBalance::accountWide($bt->bankAccount->id)
            ->dateWide($bt->date) //get runing entry by date
            ->whereStatus('confirmed')->latest()->first();
        if ($confirmedEntry) {
            return redirect()->route('portal.bank-transactions.index')->with('warning', 'Cannot Delete Transaction when confirmed');
        }
        $runningEntry = BankBalance::accountWide($bt->bankAccount->id)
            ->dateWide($bt->date) //get runing entry by date
            ->whereStatus('running')->latest()->first();
        $bt->delete();

        $replaceBalance = BankTransaction::where('date', $bt->date)
            ->where('bank_account_id', $bt->bank_account_id)
            ->latest()
            ->first();

        $runningEntry->balance = $replaceBalance->balance ?? 0;
        $runningEntry->save();

        return redirect()->route('portal.bank-transactions.index')->with('success', 'Successfully Deleted Bank Transaction');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('deleteAny', BankTransaction::class);

        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to approve.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $bts = BankTransaction::find($bulkids);

        foreach ($bts as $bt) {
            $bt->delete();
        }

        return redirect()->route('portal.bank-transactions.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function fetchDayTransactions($acct, $date)
    {
        $transactions = BankTransaction::organizationWide()
            ->accountWide($acct)->dateWide($date)
            ->select(['bank_account_id', 'code', 'balance', 'date'])->get();

        return response()->json([
            'transactions'=>$transactions,
            'currency' => $transactions[0]->bankAccount->currency_symbol,
        ]);
    }

    public function fetch(Request $request)
    {
        $limit = $request->input('length');
        $start = $request->input('start');
        $search = $request->input('search.value');
        $recordTotal = BankTransaction::all()->count();
        $totalFiltered = $recordTotal;
        $bank_account_id = $request->input('xbank_account_id');
        $xyear = $request->input('xyear');

        $bankTrans = BankTransaction::query();
        if (empty($search)) {
            $bankTrans->limit($limit);
        } else {
            $bankTrans->search($search)
                      ->offset($start)
                      ->limit($limit);
        }

        $bankAccount = BankAccount::find($bank_account_id);
        if ($bank_account_id) {
            $bankTrans->where('bank_account_id', $bank_account_id);
            $request->session()->put('bank_account_id', $bank_account_id);
        }
        if ($xyear) {
            $bankTrans->whereYear('date', $xyear);
            $request->session()->put('xyear', $xyear);
        }
        $bankTrans = $bankTrans->get();

        $data = [];
        if (!empty($bankTrans)) {
            foreach ($bankTrans as $bankTran) {
                $dataItem['id'] = $bankTran->id;
                $dataItem['code'] = $bankTran->code;
                $dataItem['date'] = date('Y-m-d', strtotime($bankTran->date));
                $dataItem['desc'] = $bankTran->desc;
                $dataItem['withdrawal'] = emptyFlag($bankTran->withdrawal) ? null : format2Dec($bankTran->withdrawal);
                $dataItem['deposit'] = emptyFlag($bankTran->deposit) ? null : format2Dec($bankTran->deposit);
                $dataItem['balance'] = format2Dec($bankTran->balance);
                $dataItem['remarks'] = $bankTran->remarks;
                $dataItem['reference'] = $bankTran->reference;
                $dataItem['bank_account_id'] = $bankTran->bank_account_id;
                $dataItem['source_doc'] = $bankTran->attachments()->first() ?? 'None';
                $dataItem['vat_input'] = format2Dec($bankTran->vat_input);
                $dataItem['vat_output'] = format2Dec($bankTran->vat_output);
                $dataItem['confirmed_beb'] = $bankTran->confirmedBeb();
                $dataItem['with_bank_statement'] = $bankTran->hasBankStatement();
                $dataItem['bank_statement_file'] = $bankTran->hasBankStatementFile();
                $dataItem['created_at'] = $bankTran->created_at->diffForHumans();
                $dataItem['vaultInCode'] = $bankTran->vaultInCode;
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
        $this->authorize('update', BankTransaction::class);

        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:jpg,jpeg,png,pdf,docs,txt',
        ]);

        DB::beginTransaction();
        try {
            $group = date('Y-m-d', strtotime($request->group_date));
            $bt = BankTransaction::where('bank_account_id', $id)
                ->where('date', $group)
                ->firstOrFail();

            if ($bt) {
                $uuid = Str::uuid();
                $bs = new BankStatement();
                $bs->date = $group;
                $bs->ref = $request->ref;
                $bs->description = $request->description;
                $bs->remarks = $request->remarks;
                $bs->bank_account_id = $id;
                $bs->save();

                if (request()->hasFile('entity_upload_file')) {
                    $file = request()->file('entity_upload_file');
                    $filename = $bt->organization->code . '/bank-transaction/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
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
        $this->authorize('import', BankTransaction::class);

        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);

        DB::beginTransaction();
        try {
            $ranges = explode(' - ', $request->group_date2);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);

            $bts = BankTransaction::where('bank_account_id', 1)
                ->whereBetween('date', [$startdate->startOfDay(), $enddate->endOfDay()])
                ->get()
                ->groupBy(function ($statement) {
                    return Carbon::parse($statement->date)->format('Y-m-d');
                });

            foreach ($bts as $key => $rows) {
                foreach ($rows as $bt) {
                    if ($bt->hasBankStatement) {
                        continue;
                    }
                }
                $uuid = Str::uuid();
                $bs = new BankStatement();
                $bs->date = $key;
                $bs->ref = $request->ref2;
                $bs->description = $request->description2;
                $bs->remarks = $request->remarks2;
                $bs->bank_account_id = $id;
                $bs->save();
                if (request()->hasFile('entity_upload_file')) {
                    $file = request()->file('entity_upload_file');
                    $filename = $bt->organization->code . '/bank-statements/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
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
        $balances = BankBalance::accountWide($request->bank_account_id)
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
                    'currency' => $record->bankAccount->currency_symbol,
                ];
            }
        }
        $grouped = collect($list);

        return response()->json(['grouped'=>$grouped]);
    }

    public function fetchBankStatement(Request $request)
    {
        $xyear = $request->input('xyear');
        $statements = BankStatement::where('bank_account_id', $request->bank_account_id)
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
            'bank_account_id' => 'required|string',
        ]);

        if ($request->hasFile('importfile')) {
            $successfulUploadsCount = 0;
            $file = $request->file('importfile');
            $filePath = $file->path();
            $headers = (new FastExcel)->sheet(1)->import($filePath)->first();

            $requiredHeaders = ['Bank Code', 'Transaction Date', 'Description', 'Deposit', 'Withdrawal', 'Balance', 'Remarks', 'Reference', 'Source Doc', 'VAT Input', 'VAT Output'];

            $missingHeaders = array_diff($requiredHeaders, array_keys($headers));

            if (count($missingHeaders) > 0) {
                session()->flash('danger', 'Invalid file format. Missing headers: ' . implode(', ', $missingHeaders));

                return redirect()->back();
            }

            $bankAccount = BankAccount::find(vaultout($request->bank_account_id));
            $bankTransaction = (new FastExcel())->sheet(1)->import($file, function ($line) use ($bankAccount, &$successfulUploadsCount) {
                if (isset($line['Bank Account']) && $line['Bank Account'] !== $bankAccount->bank_filter) {
                    return; // Skip this row (ignore it)
                }
                $bankTransaction = BankTransaction::organizationWide()
                    ->where('code', '=', $line['Bank Code'])->first();
                $requestDate = Carbon::parse($line['Transaction Date']);
                if ($bankTransaction) {
                    $bankTransaction->organization_id = auser()->active_organization_id;
                    $bankTransaction->code = $line['Bank Code'];
                    $bankTransaction->date = $line['Transaction Date'];
                    $bankTransaction->desc = $line['Description'];
                    $bankTransaction->withdrawal = intval($line['Withdrawal']) ?? null;
                    $bankTransaction->deposit = intval($line['Deposit']) ?? null;
                    $bankTransaction->balance = $line['Balance'];
                    $bankTransaction->vat_input = $line['VAT Input'] != null ? $line['VAT Input'] : null;
                    $bankTransaction->vat_output = $line['VAT Output'] != null ? $line['VAT Output'] : null;
                    $bankTransaction->remarks = $line['Remarks'];
                    $bankTransaction->reference = $line['Reference'];
                    $bankTransaction->bank_account_id = $bankTransaction->bank_account_id;
                    $bankTransaction->source_doc = $line['Source Doc'];
                    $bankTransaction->creator_id = auser()->id; // System Administrator
                    $bankTransaction->save();
                } else {
                    $bankTransaction = BankTransaction::create([
                        'organization_id' => auser()->active_organization_id,
                        'code' => $line['Bank Code'],
                        'date' => $requestDate->toDateString(),
                        'desc' => $line['Description'],
                        'withdrawal' => intval($line['Withdrawal']) ?? null,
                        'deposit' => intval($line['Deposit']) ?? null,
                        'balance' => $line['Balance'],
                        'vat_input' => $line['VAT Input'] != null ? $line['VAT Input'] : null,
                        'vat_output' => $line['VAT Output'] != null ? $line['VAT Output'] : null,
                        'remarks' => $line['Remarks'],
                        'reference' => $line['Reference'],
                        'bank_account_id' => $bankAccount->id,
                        'source_doc' => $line['Source Doc'],
                        'creator_id' => 1, // System Administrator
                    ]);
                }
                if ($line['Source Doc'] && Storage::disk()->exists($line['Source Doc'])) {
                    $uuid = Str::uuid();
                    // Extract the path
                    $path = substr($line['Source Doc'], 12, $lastSlashPos - 12);
                    // Assuming 'attachments/' has a fixed length of 12 characters
                    if ($bankTransaction->attachments()->first()->attachment === $line['Source Doc']) {
                        $bankTransaction->attachments()->where('attachment', $line['Source Doc'])->delete();
                    }
                    $media = new MediaFile([
                        'name' => $path,
                        'uuid' => $uuid,
                        'attachment' => $line['Source Doc'],
                        'type' => 'ff',
                        'creator_id' => auser()->id,
                    ]);
                    $bankTransaction->attachments()->save($media);
                }
                if ($bankTransaction) {
                    $beginningEntry = BankBalance::accountWide($bankAccount->id)->whereStatus('beginning')->first();
                    $runningEntry = BankBalance::accountWide($bankAccount->id)
                        ->dateWide($request->date) //get runing entry by date
                        ->whereStatus('running')->latest()->first();
                    $confirmedEntry = BankBalance::accountWide($bankAccount->id)
                        ->dateWide($request->date) //get runing entry by date
                        ->whereStatus('confirmed')->latest()->first();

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
                        //case: create first running entry when there is none
                        if (!$runningEntry) {
                            BankBalance::updateOrCreate(
                                [
                                    'date' => $requestDate->toDateString() ?? '',
                                    'status' => 'running' ?? '',
                                ],
                                [
                                    'organization_id' => $bankTransaction->organization_id,
                                    'bank_account_id' => $bankAccount->id,
                                    'date' => $requestDate->toDateString(),
                                    'balance' => $line['Balance'],
                                    'status' => 'running',
                                    'remarks' => 'Running Balance',
                                ]
                            );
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
                    } else {
                        return redirect()->back()
                            ->withDanger('Cannot create entry when beginning balance date is invalid.');
                    }
                }
                if ($bankTransaction) {
                    // Increment the successful uploads count
                    $successfulUploadsCount++;
                }

                return $bankTransaction;
            });
            if ($successfulUploadsCount > 0) {
                session()->flash('success', 'Bank Transaction data has been imported! Existing entries were updated!');
            } else {
                session()->flash('warning', 'No Data has been uploaded');
            }

            return redirect()->route('portal.bank-transactions.index', $request->bank_account_id);
        }
    }
}
