<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Models\DisbursementSetting;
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

        $cavAmount = DisbursementSetting::organizationWide()
            ->where('type', 'cav')->first()?->amount;
        $chvAmount = DisbursementSetting::organizationWide()
        ->where('type', 'chv')->first()?->amount;
        $pcvAmount = DisbursementSetting::organizationWide()
        ->where('type', 'pcv')->first()?->amount;
        $txvAmount = DisbursementSetting::organizationWide()
        ->where('type', 'txv')->first()?->amount;
        $dbvAmount = DisbursementSetting::organizationWide()
        ->where('type', 'dbv')->first()?->amount;

        return view('portal.organization.disbursement-settings', compact('breadcrumbs', 'cavAmount', 'chvAmount', 'pcvAmount', 'txvAmount', 'dbvAmount'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'cav_type' => 'nullable|string',
            'chv_type' => 'nullable|string',
            'pcv_type' => 'nullable|string',
            'txv_type' => 'nullable|string',
            'dbv_type' => 'nullable|string',
            'cav_amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'chv_amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'pcv_amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'txv_amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'dbv_amount' => 'nullable|numeric|regex:/^\d+(\.\d{1,2})?$/',
        ]);

        $types = ['cav', 'chv', 'pcv', 'txv', 'dbv'];

        foreach ($types as $type) {
            $typeField = "{$type}_type";
            $amountField = "{$type}_amount";

            $typeValue = $request->input($typeField);
            $amountValue = $request->input($amountField);

            if ($typeValue !== null && $amountValue !== null) {
                $disbursement = DisbursementSetting::organizationWide()
                    ->where('type', $typeValue)->first();

                if ($disbursement) {
                    $disbursement->amount = $amountValue;
                    $disbursement->save();
                } else {
                    if ($amountValue > 0) {
                        DisbursementSetting::create([
                            'organization_id' => auth()->user()->active_organization_id,
                            'type' => $typeValue,
                            'amount' => $amountValue,
                        ]);
                    }
                }
            }
        }

        return redirect()->route('portal.organization.disbursement-settings.index')
            ->withSuccess('Updated disbursement settings.');
    }

}
