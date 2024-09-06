<?php

namespace App\Http\Controllers\Banking;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\BudgetAllocation;
use App\Exports\Banking\BankTransactionExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Banking\BankTransactionStoreRequest;
use App\Http\Requests\Banking\BankTransactionUpdateRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Imports\BankTransactionImport;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessImport;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankStatement;
use App\Models\Banking\BankTransaction;
use App\Models\ConversionRate;
use App\Models\MediaFile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BankTransactionController extends Controller
{
    public function index(Request $request, $cipher = null)
    {
        $this->authorize('view-any', BankTransaction::class);
        $organization = auser()->organization;
        if ($cipher != null) {
            $bankAcct = BankAccount::find(decrypt($cipher));
        } else {
            $bankAcct = BankAccount::organizationWide()->active()->latest()->first();
        }

        if (! $bankAcct) {
            return redirect()
                ->route(userside().'.bank-accounts.index')
                ->withInfo('Please create Bank Account first..');
        }

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => $organization->name],
            ['link' => route(userside().'.bank-accounts.index'), 'name' => 'Banks Accounts'],
            ['name' => $bankAcct?->bank_filter],
        ];

        $bankAcctId = $bankAcct->id;
        $year = $request->query('year') ?? date('Y');

        session()->forget(['bank_account_id', 'xyear']);
        session()->put('bank_account_id', $bankAcctId);
        session()->put('xyear', $year);

        $acctDate = null;
        $acctBalance = null;
        if ($bankAcct) {
            $acctDate = $bankAcct->beginning_entry?->date;
            $acctBalance = $bankAcct->beginning_entry?->balance;

            if ($bankAcct->balances && $bankAcct->balances->count() > 1) {
                $acctDate = $bankAcct->latest_entry?->date;
                $acctBalance = $bankAcct->latest_entry?->balance;
            }
        }

        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'balances',
                'creator',
                'accountType',
                'bank',
            ])
            ->active()
            ->get();

        $search = $request->get('search', '');
        $perPage = $request->get('perPage', 20);
        $transactions = BankTransaction::query()
            ->with([
                'bankAccount.balances',
                'creator',
                'transactionable'
            ])
            ->organizationWide()
            ->whereBankAccountId($bankAcctId)
            ->whereYear('date', $year)
            ->when($request->get('startDate') && $request->get('endDate'), function ($q) use ($request) {
                $startDate = Carbon::parse($request->get('startDate'))->format('Y-m-d');
                $endDate = Carbon::parse($request->get('endDate'))->format('Y-m-d');
                $q->whereBetween('date', [$startDate, $endDate]);
            })
            ->search($search)
            ->orderBy('date', 'asc')
            ->orderBy('level', 'desc')
            ->paginate($perPage)
            ->withQueryString();
        $transactions->setCollection($transactions->groupBy('viewDate'));
        $conversionRate = ConversionRate::query()->where('date', '=', date('Y-m-d'))->first()?->amount;

        if ($request->ajax()) {
            return view('banking.transactions.table', ['transactions' => $transactions]);
        }

        return view(
            'banking.transactions.index',
            compact('breadcrumbs', 'organization', 'bankAccounts', 'bankAcct', 'acctDate', 'acctBalance', 'year', 'transactions', 'conversionRate')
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
            return redirect()
                ->back()
                ->withDanger('Cannot create entry when entered date has confirmed balance already.');
        }

        if ($beginningEntry) {
            $beginningDate = Carbon::parse($beginningEntry->date);
            //case: request date should be greater than or equal to beginning balance date
            if ($beginningDate > $requestDate) {
                return redirect()
                    ->back()
                    ->withDanger('Cannot create entry when entered date is less than beginning balance date');
            }
            //case: transaction type is withdrawal
            if ($request->txntype == 'withdrawal') {
                if (! $runningEntry) {
                    $latestEntry = BankBalance::accountWide($bankAcctId)
                        ->latestDateWide($request->date) //get runing entry by date
                        ->latest()->first();
                    if ($latestEntry?->balance < $request->withdrawal) {
                        return redirect()
                            ->back()
                            ->withDanger('Cannot create withdraw entry when entry balance will result negative');
                    }
                } else {
                    // case: if request date is equal to running entry and current running entry is not zero
                    if ($request->date == $runningEntry->date && $runningEntry->balance < $request->withdrawal) {
                        return redirect()
                            ->back()
                            ->withDanger('Cannot create withdraw entry when entry balance is negative');
                    }
                }
            }
            //case: create first running entry when there is none
            if (! $runningEntry) {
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
                    return redirect()
                        ->back()
                        ->withDanger('Cannot create withdraw entry when running balance is 0.00');
                }
                //case: when there is latest running entry, update it
                $runningEntry->balance = $request->balance;
                $runningEntry->save();
            }
        } else {
            return redirect()
                ->back()
                ->withDanger('Cannot create entry when beginning balance date is invalid.');
        }

        if($request->transaction_type) {
            $moduleMap = [
                'Invoice' => 'App\\Models\\Inflows\\Invoice',
                'OtherInflow' => 'App\\Models\\Inflows\\OtherInflow',
                'PaymentRequest' => 'App\\Models\\Outflows\\PaymentRequest',
                'BudgetAllocation' => 'App\\Models\\Outflows\\BudgetAllocation',
            ];

            if (!array_key_exists($request->transaction_type, $moduleMap)) {
                return redirect()->back()->withErrors([
                    'transaction_type' => 'Invalid module type selected.'
                ]);
            }

            $modelClass = $moduleMap[$request->transaction_type];
            $relatedModel = $modelClass::where('code', $request->transaction_code)->first();
            if (!$relatedModel) {
                return redirect()->back()
                    ->withErrors([
                        'transaction_code' => 'No such ID found in the selected module.'
                    ]);
            }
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
        $bt->transactionable_type = $modelClass ?? null;
        $bt->transactionable_id = $relatedModel?->id ?? null;
        $bt->save();

        if (request()->hasFile('source_doc')) {
            foreach ($request->file('source_doc') as $file) {
                $uuid = Str::uuid();
                $btsd = $bt->attachments()->whereType('ff')->first();
                if ($btsd && sftpFileExists($btsd->attachment)) {
                    deleteSftpFile($btsd->attachment);
                }
                $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                $filename = obfuscate($organization->code).'/bank-sources/ff/'.$basicName;
                $path = $filename;
                storeSftpFile($path, $file);

                $media = new MediaFile([
                    'name' => $basicName,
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

        if ($request->conversion_rate) {
            ConversionRate::query()->updateOrCreate(
                ['date' => $bt->formattedDate],
                ['amount' => $request->conversion_rate]
            );
        }

        return redirect()->back()
            ->withSuccess('Successfully Created Bank Transaction and updated bank balance for '.date('F j, Y', strtotime($request->date)));
    }

    public function edit($cipher)
    {
        $ba = BankTransaction::whereCode(decrypt($cipher))->first();

        return response()->json($ba);
    }

    public function update(BankTransactionUpdateRequest $request, $cipher)
    {
        $this->authorize('update', BankTransaction::class);

        $validated = $request->validated();
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $bt = BankTransaction::organizationWide()->where('code', $decipher)->first();
        $confirmedEntry = BankBalance::accountWide($bt->bankAccount->id)
            ->dateWide($bt->date) //get runing entry by date
            ->whereStatus('confirmed')->latest()->first();
        if ($confirmedEntry) {
            return redirect()
                // ->route(userside() . '.bank-transactions.index')
                ->back()
                ->withWarning('Cannot Update Transaction when confirmed');
        }

        $bt->update($validated);

        if($request->transaction_type) {
            $moduleMap = [
                'Invoice' => 'App\\Models\\Inflows\\Invoice',
                'OtherInflow' => 'App\\Models\\Inflows\\OtherInflow',
                'PaymentRequest' => 'App\\Models\\Outflows\\PaymentRequest',
                'BudgetAllocation' => 'App\\Models\\Outflows\\BudgetAllocation',
            ];

            if (!array_key_exists($request->transaction_type, $moduleMap)) {
                return redirect()->back()->withErrors([
                    'transaction_type' => 'Invalid module type selected.'
                ]);
            }

            $modelClass = $moduleMap[$request->transaction_type];
            $relatedModel = $modelClass::where('code', $request->transaction_code)->first();
            if (!$relatedModel) {
                return redirect()->back()
                    ->withErrors([
                        'transaction_code' => 'No such ID found in the selected module.'
                    ]);
            }

            $bt->transactionable_type = $modelClass ?? null;
            $bt->transactionable_id = $relatedModel?->id ?? null;
            $bt->save();
        }

        if (request()->hasFile('source_doc')) {
            foreach ($request->file('source_doc') as $file) {
                $uuid = Str::uuid();
                $btsd = $bt->attachments()->whereType('ff')->first();
                if ($btsd && sftpFileExists($btsd->attachment)) {
                    deleteSftpFile($btsd->attachment);
                }
                $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                $filename = obfuscate($organization->code).'/bank-sources/ff/'.$basicName;
                $path = $filename;
                storeSftpFile($path, $file);

                $media = new MediaFile([
                    'name' => $basicName,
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

        if ($request->conversion_rate) {
            ConversionRate::query()->updateOrCreate(
                ['date' => $bt->formattedDate],
                ['amount' => $request->conversion_rate]
            );
        }

        return redirect()
            // ->route(userside() . '.bank-transactions.index')
            ->back()
            ->withSuccess('Successfully Updated Bank Transaction');
    }

    public function destroy($id)
    {
        $this->authorize('delete', BankTransaction::class);

        $bt = BankTransaction::findOrFail($id);
        $confirmedEntry = BankBalance::accountWide($bt->bankAccount->id)
            ->dateWide($bt->date) //get runing entry by date
            ->whereStatus('confirmed')->latest()->first();
        if ($confirmedEntry) {
            return redirect()
                ->route(userside().'.bank-transactions.index')
                ->withWarning('Cannot Delete Transaction when confirmed');
        }
        $bt->delete();

        return redirect()
            ->back()
            // ->route(userside() . '.bank-transactions.index')
            ->withSuccess('Successfully Deleted Bank Transaction');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('deleteAny', BankTransaction::class);
        $bulkids = explode(',', $request->bulkids);
        $bts = BankTransaction::find($bulkids);

        foreach ($bts as $bt) {
            $confirmedEntry = BankBalance::accountWide($bt->bankAccount->id)
                ->dateWide($bt->date) //get runing entry by date
                ->whereStatus('confirmed')->latest()->first();
            if ($confirmedEntry) {
                return redirect()
                    ->route(userside().'.bank-transactions.index')
                    ->withWarning('Cannot Delete Transaction when confirmed');
            }
            $bt->delete();
        }

        return redirect()
            ->back()
            // ->route(userside() . '.bank-transactions.index')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function fetchDayTransactions($acct, $date)
    {
        $transactions = BankTransaction::organizationWide()
            ->accountWide($acct)->dateWide($date)
            ->with('bankAccount', 'bankAccount.currency')
            ->select(['bank_account_id', 'code', 'balance', 'date', 'level'])->get();

        return response()->json([
            'transactions' => $transactions,
            'currency' => $transactions[0]->bankAccount?->currency->symbol,
        ]);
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
                ->lockForUpdate()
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
                    $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                    $filename = obfuscate($bt->organization->code).'/bank-statements/sf/'.$basicName;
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

                return response()->json(['status' => 'success']);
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

            $bts = BankTransaction::where('bank_account_id', $id)
                ->whereBetween('date', [$startdate->startOfDay(), $enddate->endOfDay()])
                ->get()
                ->groupBy(function ($statement) {
                    return Carbon::parse($statement->date)->format('Y-m-d');
                });

            foreach ($bts as $key => $rows) {
                if ($rows->first()->hasBankStatement()) {
                    continue;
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
                    $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                    $filename = obfuscate($rows->first()->organization->code).'/bank-statements/sf/'.$basicName;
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

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json($e->getMessage());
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
                    'currency' => $record->bankAccount?->currency_code,
                ];
            }
        }
        $grouped = collect($list);

        return response()->json(['grouped' => $grouped]);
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

        return response()->json(['grouped' => $grouped]);
    }

    public function bankStatementDestroy($id)
    {
        $bankStatement = BankStatement::query()->with('attachments')->findOrFail($id);
        if ($bankStatement->attachments->count() > 1) {
            $bankStatement->attachments->map(function (MediaFile $file) {
                deleteSftpFile($file->attachment);
            });

            $bankStatement->attachments()->delete();
        }
        $bankStatement->delete();

        return redirect()
            ->back()
            ->withSuccess('Remove bank statement successfully');
    }

    public function import(Request $request)
    {
        $request->validate([
            'importFile' => 'required|file|mimes:xlsx,xls|max:30720', // 30 MB
            'bank_account_id' => 'required',
        ]);
        $file = $request->file('importFile')->storePublicly('imports/temp', 'local_public');

        $organization = auser()->organization;
        $bank_account_id = decrypt($request->bank_account_id);
        $creator = auser()->id;
        ProcessImport::dispatch(new BankTransactionImport($bank_account_id, $organization->id, $creator), $file, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('import');

        return redirect()->back()->withInfo('Your Import has begun and will processed in background.');
    }

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);

        $organization = auser()->organization;
        $bank_account_id = session('bank_account_id');
        $xyear = session('xyear');

        ProcessExport::dispatch(new BankTransactionExport($bank_account_id, $organization->id, $xyear), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()->back()->withInfo('Your Export has begun and will processed in background.');
    }
}
