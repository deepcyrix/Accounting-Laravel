<?php

namespace App\Http\Controllers\Core\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\Settings\SaveJournalEntrySettingRequest;
use App\Models\Core\Settings\JournalEntrySetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class JournalEntrySettingController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $this->authorize('view', $organization);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $allowedModules = [
            'Sales Invoice',
            'Service Invoice',
            'Progress Billing Invoice',
            'Acknowledgment Receipt',
            'Other Inflow',
            'Payment Request',
            'Cash Advance',
            'Project Cash Advance',
            'Cash Voucher',
            'Check Voucher',
            'Petty Cash Voucher',
            'Telex Voucher',
            'Voucher',
            'Budget Allocation',
        ];

        $modules = getDocModules([
            'include_groups' => [],
            'include' => $allowedModules,
        ]);

        $labelOverrides = [
            'Voucher' => 'Disbursement Voucher',
            'Service Invoice' => 'Service Billing',
            'Other Inflow' => 'Other Inflow Details',
            'Budget Allocation' => 'Budget Allocation Details',
        ];

        $moduleOrder = array_flip($allowedModules);

        $mappedModules = $modules
            ->sortBy(fn ($module) => $moduleOrder[$module->name] ?? 999)
            ->values()
            ->map(function ($module) use ($labelOverrides) {
                return (object) [
                    'slug_name' => Str::slug(Str::plural($module->name)),
                    'label_name' => $labelOverrides[$module->name] ?? $module->name,
                ];
            });

        if (! $request->get('moduleTab')) {
            $request->merge([
                'moduleTab' => $mappedModules->first()?->slug_name,
            ]);
        }

        return view('portal.organization.journal-entry-settings.index', [
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'modules' => $mappedModules,
        ]);
    }

    public function saved(SaveJournalEntrySettingRequest $request)
    {
        $organization = auser()->organization;
        $this->authorize('update', $organization);

        $validated = $request->validated();

        DB::transaction(function () use ($organization, $validated) {
            JournalEntrySetting::updateOrCreate(
                [
                    'organization_id' => $organization->id,
                    'document_type' => $validated['documentType'],
                ],
                [
                    'default_debit_chart_of_account_id' => $validated['default_debit_chart_of_account_id'] ?? null,
                    'default_credit_chart_of_account_id' => $validated['default_credit_chart_of_account_id'] ?? null,
                    'creator_id' => auser()->id,
                ]
            );
        });

        return redirect()
            ->route('portal.organization.journal-entry-settings.index', [
                'moduleTab' => $validated['documentType'],
            ])
            ->withSuccess('Journal entry settings saved successfully.');
    }
}
