<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Signatory;
use Illuminate\Http\Request;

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
            // Add other related models here
        ];

        $modelsWithSignatories = collect($relatedModels)->map(function ($model) {
            return [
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
            'organization_id' => 'required',
            'title' => 'required',
            'name' => 'required',
            'position' => 'required',
            'level' => 'required',
        ]);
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
