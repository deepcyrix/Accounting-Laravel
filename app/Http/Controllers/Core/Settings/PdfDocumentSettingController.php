<?php

namespace App\Http\Controllers\Core\Settings;

use App\Http\Controllers\Controller;
use App\Models\Core\Category;
use App\Models\Core\Settings\PdfDocumentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PdfDocumentSettingController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $modules = getDocModules([
            'include_groups' => ['transactional'],
            'exclude' => [
                'Journal Entry',
                'Bank Account',
                'Bank Transaction'
            ],
        ]);

        $labelOverrides = [
            'Voucher' => 'Disbursement Voucher',
            'Service Invoice' => 'Service Billing',
            // Add more overrides here as needed
        ];

        $mappedModules = $modules->map(function ($module) use($labelOverrides) {
            return (object) [
                'slug_name'  => Str::slug(Str::plural($module->name)), // e.g. Payment Request -> payment-requests
                'label_name' => $labelOverrides[$module->name] ?? $module->name,
            ];
        });

        if (!$request->get('moduleTab')) {
            $request->merge([
                'moduleTab' => $mappedModules->first()->slug_name
            ]);
        }


        return view('portal.organization.pdf-document-settings.index', [
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'modules' => $mappedModules,
        ]);
    }

    public function saved(Request $request)
    {
        $validated = $request->validate([
            'documentType' => ['required', 'string', 'max:255'],
            'categoryIds' => ['nullable', 'array'],
            'categoryIds.*' => ['integer'],
        ]);

        $organization = auser()->organization;
        $showDocumentStamp = $request->boolean('show_document_stamp');

        $categoryIds = Category::query()
            ->where('organization_id', $organization->id)
            ->whereNull('parent_id')
            ->whereIn('id', $validated['categoryIds'] ?? [])
            ->pluck('id')
            ->all();

        

        $stampSettings = $showDocumentStamp
            ? [
                'show_prepared_by' => $request->boolean('show_prepared_by'),
                'show_reviewed_by' => $request->boolean('show_reviewed_by'),
                'show_approved_by' => $request->boolean('show_approved_by'),
                'show_received_by' => $request->boolean('show_received_by'),
                'show_manual_approver' => $request->boolean('show_manual_approver'),
            ]
            : [
                'show_prepared_by' => false,
                'show_reviewed_by' => false,
                'show_approved_by' => false,
                'show_received_by' => false,
                'show_manual_approver' => false,
            ];

        $show_manual_approver = $request->boolean('show_manual_approver');

        DB::transaction(function () use ($organization, $validated, $categoryIds, $showDocumentStamp, $stampSettings, $show_manual_approver) {
            PdfDocumentSetting::updateOrCreate(
                [
                    'organization_id' => $organization->id,
                    'document_type' => $validated['documentType'],
                ],
                [
                    'category_ids' => $categoryIds,
                    'show_document_stamp' => $showDocumentStamp,
                    ...$stampSettings,
                    'show_manual_approver' => $show_manual_approver,
                    'creator_id' => auser()->id,
                ]
            );
        });

        return redirect()
            ->route('portal.organization.pdf-document-settings.index', [
                'moduleTab' => $validated['documentType'],
            ])
            ->with('success', 'PDF document settings saved successfully.');
    }
}
