<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Signatory;
use Illuminate\Http\Request;
use App\Http\Requests\BatchDeleteRequest;

class SignatoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Signatory'],
        ];

        $search = $request->get('search', '');
        $signatories = Signatory::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();
        
        $relatedModels = [
            \App\Models\Inflows\SalesOrder::class,
            \App\Models\Inflows\Invoice::class,
            \App\Models\Inflows\OtherInflow::class,
            \App\Models\Inflows\AcknowledgementReceipt::class,
            \App\Models\Outflows\BudgetAllocation::class,
            \App\Models\Outflows\CashAdvance::class,
            \App\Models\Outflows\CashVoucher::class,
            \App\Models\Outflows\CheckVoucher::class,
            \App\Models\Outflows\PaymentRequest::class,
            \App\Models\Outflows\PettyCashVoucher::class,
            \App\Models\Outflows\ProjectCashAdvance::class,
            \App\Models\Outflows\TelexVoucher::class,
            // Add other related models here
        ];

        $modelsWithSignatories = collect($relatedModels)->map(function ($model) {
            return [
                'model' => $model,
                'name' => class_basename($model),
                'data' => $model::all(),
            ];
        });

        if ($request->ajax()) {
            return view('core.signatories.table', compact('signatories'));
        }

        return view('core.signatories.index', compact('breadcrumbs', 'signatories', 'search','modelsWithSignatories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'module' => 'required',
            'title' => 'required',
            'name' => 'required',
            'position' => 'required',
            'level' => 'nullable',
        ]);

        $moduleName = $request->module;
        if (class_exists($moduleName)) {
            if ($request->selentries && count($request->selentries) > 0) {
                foreach ($request->selentries as $entry) {
                    $sentry = $moduleName::find($entry);
                    $signatory = new Signatory();
                    $signatory->organization_id = $sentry->organization_id;
                    $signatory->title = $request->title;
                    $signatory->name = $request->name;
                    $signatory->position = $request->position;
                    if($request->level){
                        $signatory->level = $request->level;
                    }
                    else{
                        $maxLevel = $sentry->signatories()->max('level') ?? 0;
                        $signatory->level = $maxLevel + 1;
                    }
                    $signatory->save();
                    $sentry->signatories()->save($signatory);
                }
                return redirect()
                        ->route(
                            'core.signatories.index'
                        )
                        ->withSuccess('Signatory added successfully!');
            }
            else{
                return redirect()
                    ->route(
                        'core.signatories.index'
                    )
                    ->withDanger('No entries entered!');
            }
        }
        else {
            return redirect()
                ->route(
                    'core.signatories.index'
                )
                ->withDanger('Module is not valid!');
        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $signatory = Signatory::find($id);

        return response()->json($signatory);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $signatory = Signatory::find($id);

        $validatedData = $request->validate([
            'title' => 'required',
            'name' => 'required',
            'position' => 'required',
            'level' => 'nullable',
        ]);

        $signatory->title = $request->title;
        $signatory->name = $request->name;
        $signatory->position = $request->position;
        $signatory->level = $request->level;
        $signatory->save();

        if (url()->previous() === route('core.signatories.index')) {
            return redirect()
                ->route('core.signatories.index')
                ->withSuccess('Signatory updated successfully!');
        } else {
            return redirect()
                ->back()
                ->withSuccess('Signatory updated successfully!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $signatory = Signatory::find($id);

        $signatory->delete();

        if (url()->previous() === route('core.signatories.index')) {
            return redirect()
                ->route('core.signatories.index')
                ->withSuccess('Signatory deleted successfully!');
        } else {
            return redirect()
                ->back()
                ->withSuccess('Signatory deleted successfully!');
        }
    }

    public function batchDelete(BatchDeleteRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        Signatory::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.signatories.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
