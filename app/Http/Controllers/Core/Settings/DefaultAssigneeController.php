<?php

namespace App\Http\Controllers\Core\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\Settings\SaveAssigneeSettingsRequest;
use App\Models\Core\Settings\ApprovalPolicy;
use App\Models\Core\Settings\DefaultAssignee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DefaultAssigneeController extends Controller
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
                'Sales Order',
                'Job Order',
                'Acknowledgment Receipt',
                'Other Inflow'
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


        return view('portal.organization.assignee-settings.index', [
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'modules' => $mappedModules,
        ]);
    }

    public function saved(SaveAssigneeSettingsRequest $request)
    {
        $validated = $request->validated();

        try {
            $organization = auser()->organization;

            DB::transaction(function () use ($validated, $organization, $request) {
                $documentType = $validated['documentType'];

                if ($request->is_enabled) {
                    // Save Default Reviewers
                    $reviewer = DefaultAssignee::firstOrCreate(
                        [
                            'organization_id' => $organization->id,
                            'document_type' => $documentType,
                            'type' => 'reviewer',
                        ],
                        [
                            'creator_id' => auser()->id
                        ]
                    );

                    $reviewer->update([
                        'user_ids' => $validated['reviewers'] ?? [],
                        'creator_id' => auser()->id,
                    ]);

                    // Save Default Approvers
                    $approver = DefaultAssignee::firstOrCreate(
                        [
                            'organization_id' => $organization->id,
                            'document_type' => $documentType,
                            'type' => 'approver',
                        ],
                        [
                            'creator_id' => auser()->id
                        ]
                    );

                    $approver->update([
                        'user_ids' => $validated['approvers'] ?? [],
                        'creator_id' => auser()->id,
                    ]);
                }
                

                // Save Approval Policy

                // Reviewer
                ApprovalPolicy::updateOrCreate(
                    [
                        'organization_id' => $organization->id,
                        'document_type' => $documentType,
                        'type' => 'reviewer'
                    ],
                    [
                        'min_assignable' => $validated['reviewer_min_assignable'],
                        'max_assignable' => $validated['reviewer_max_assignable'],
                        'required_count' => $validated['reviewer_required_count'] ?? 1,
                        'completion_mode' => $validated['completionMode'] ?? 'all',
                        'is_enabled' => $request->is_enabled ? true : false,
                    ]
                );

                // Approver
                ApprovalPolicy::updateOrCreate(
                    [
                        'organization_id' => $organization->id,
                        'document_type' => $documentType,
                        'type' => 'approver'
                    ],
                    [
                        'min_assignable' => $validated['approver_min_assignable'],
                        'max_assignable' => $validated['approver_max_assignable'],
                        'required_count' => $validated['approver_required_count'] ?? 1,
                        'completion_mode' => $validated['completionMode'] ?? 'all',
                        'is_enabled' => $request->is_enabled ? true : false,
                    ]
                );
            });

            return redirect()
                ->to($request->input('previous_url', url()->previous()))
                // ->route('portal.organization.assignee-settings.index')
                ->with('success', 'Default Reviewer(s) and Approver(s) settings successfully set.');


        } catch (\Exception $e) {

            return redirect()
                // ->back()
                ->to($request->input('previous_url', url()->previous()))
                ->withInput()
                ->withDanger('Something went wrong. Please try again. '.$e->getMessage());
        }
    }

}
