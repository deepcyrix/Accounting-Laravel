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
                'Other Inflow',
                'Budget Allocation',
                'Bank Account',
                'Bank Transaction',
                'Debit Note'
            ],
        ]);

        $labelOverrides = [
            'Voucher' => 'Disbursement Voucher',
            'Service Invoice' => 'Service Billing',
            // Add more overrides here as needed
        ];

        $mappedModules = $modules->map(function ($module) use ($labelOverrides) {
            return (object) [
                'slug_name'   => Str::slug(Str::plural($module->name)), // e.g. Payment Request -> payment-requests
                'label_name'  => $labelOverrides[$module->name] ?? $module->name,
                'model_class' => $this->resolveModelClass($module->name),
            ];
        });

        if (!$request->get('moduleTab') || !$request->get('modelClass')) {
            $request->merge([
                'modelClass' => $mappedModules->first()->model_class,
                'moduleTab' => $mappedModules->first()->slug_name
            ]);
        }


        return view('portal.organization.assignee-settings.index', [
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'modules' => $mappedModules,
        ]);
    }

    private function resolveModelClass(string $moduleName): ?string
    {
        $modelMap = [
            // Outflows
            'Payment Request' => \App\Models\Outflows\PaymentRequest::class,
            'Cash Advance' => \App\Models\Outflows\CashAdvance::class,
            'Project Cash Advance' => \App\Models\Outflows\ProjectCashAdvance::class,
            'Cash Voucher' => \App\Models\Outflows\CashVoucher::class,
            'Check Voucher' => \App\Models\Outflows\CheckVoucher::class,
            'Petty Cash Voucher' => \App\Models\Outflows\PettyCashVoucher::class,
            'Telex Voucher' => \App\Models\Outflows\TelexVoucher::class,
            'Voucher' => \App\Models\Outflows\Voucher::class,


            // Inflows
            'Sales Invoice' => \App\Models\Inflows\Invoice::class,
            'Service Invoice' => \App\Models\Inflows\Invoice::class,
            'Service Billing' => \App\Models\Inflows\Invoice::class,
            'Progress Billing Invoice' => \App\Models\Inflows\Invoice::class,
        ];

        return $modelMap[$moduleName] ?? null;
    }

    public function resolveStatusTransition(string $modelClass, bool $isEnabled, $forQuery = false): string
    {
        $statusMap = [
            \App\Models\Inflows\Invoice::class => [
                'enabled' => 'For Review',
                'disabled' => 'For Approval',
            ],
            \App\Models\Outflows\PaymentRequest::class => [
                'enabled' => 'For Review',
                'disabled' => 'For Approval',
            ],
            \App\Models\Outflows\CashAdvance::class => [
                'enabled' => 'review',
                'disabled' => 'submitted',
            ],
            \App\Models\Outflows\ProjectCashAdvance::class => [
                'enabled' => 'review',
                'disabled' => 'submitted',
            ],
            \App\Models\Outflows\CashVoucher::class => [
                'enabled' => 'review',
                'disabled' => 'submitted',
            ],
            \App\Models\Outflows\CheckVoucher::class => [
                'enabled' => 'review',
                'disabled' => 'submitted',
            ],
            \App\Models\Outflows\PettyCashVoucher::class => [
                'enabled' => 'review',
                'disabled' => 'submitted',
            ],
            \App\Models\Outflows\TelexVoucher::class => [
                'enabled' => 'review',
                'disabled' => 'submitted',
            ],
            \App\Models\Outflows\Voucher::class => [
                'enabled' => 'review',
                'disabled' => 'submitted',
            ],
        ];

        $transition = $statusMap[$modelClass] ?? [
            'enabled' => 'For Review',
            'disabled' => 'For Approval',
        ];

        if ($forQuery) {
            return $isEnabled ? $transition['disabled'] : $transition ['enabled'];
        }

        return $isEnabled ? $transition['enabled'] : $transition['disabled'];
    }

    protected function syncDocumentStatuses($models, bool $isEnabled, bool $shouldRemoveAssignees, string $targetStatus): void
    {
        foreach ($models as $model) {
            if (!method_exists($model, 'advanceStatus')) {
                continue;
            }

            if ($shouldRemoveAssignees && method_exists($model, 'assignees')) {
                $model->assignees()->delete();
                $model->reviews()->delete();
                $model->approvers()->where('type', 'reviewer')->delete();
            }

            $model->advanceStatus($targetStatus);
        }
    }

    public function saved(SaveAssigneeSettingsRequest $request)
    {
        $validated = $request->validated();

        try {
            $organization = auser()->organization;
            $modelClass = $request->get('modelClass');

            DB::transaction(function () use ($validated, $organization, $request, $modelClass) {
                $documentType = $validated['documentType'];
                $isEnabled = (bool) $request->get('is_enabled') ?? false;

                $documents = $modelClass::where('organization_id', $organization->id)
                    ->with(['statusFlags'])
                    ->whereHas('latestStatus', function ($query_status) use ($isEnabled, $modelClass) {
                        $query_status->where('name', $this->resolveStatusTransition($modelClass, $isEnabled, true));
                    })
                    ->when($documentType === 'sales-invoices', function ($query) {
                        $query->where('category', 'sales');
                    })
                    ->when($documentType === 'service-invoices', function ($query) {
                        $query->where('category', 'service');
                    })
                    ->when($documentType === 'progress-billing-invoices', function ($query) {
                        $query->where('category', 'progress-billing');
                    })
                    ->get();

                // $targetStatus = $isEnabled ? 'For Review' : 'For Approval';
                $targetStatus = $this->resolveStatusTransition($modelClass, $isEnabled);
                $shouldRemoveAssignees = !$isEnabled && method_exists($modelClass, 'assignees');

                $this->syncDocumentStatuses($documents, $isEnabled, $shouldRemoveAssignees, $targetStatus);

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
