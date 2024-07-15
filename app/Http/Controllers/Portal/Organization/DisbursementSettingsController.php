<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;

class DisbursementSettingsController extends Controller
{
    public function index()
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $currencies = Currency::all();

        return view('portal.organization.disbursement-settings', compact('breadcrumbs', 'currencies'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'currency_id' => 'required|numeric|exists:mysql2.currencies,id',
            'other_currency_id' => 'nullable|numeric|exists:mysql2.currencies,id',
            'third_currency_id' => 'nullable|numeric|exists:mysql2.currencies,id',
            'fourth_currency_id' => 'nullable|numeric|exists:mysql2.currencies,id',
        ]);

        $organization = auser()->organization;
        $organization->currency_id = $request->currency_id ?? 111; //111 is PHP
        $organization->other_currency_id = $request->other_currency_id ?? null;
        $organization->third_currency_id = $request->third_currency_id ?? null;
        $organization->fourth_currency_id = $request->fourth_currency_id ?? null;
        $organization->save();

        return redirect()->route('portal.organization.disbursement-settings.index')
            ->withSuccess('Updated disbursement settings..');
    }
}
