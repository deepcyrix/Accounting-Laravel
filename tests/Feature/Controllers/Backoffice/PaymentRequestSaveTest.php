<?php

use App\Models\Activity;
use App\Models\Organization;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PaymentRequestItem;
use App\Models\Permission;
use App\Models\Platform;
use App\Models\Project;
use App\Models\User;
use App\Models\Vendor;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    config(['database.default' => 'mysql']);

    $platform = Platform::where('alias', 'maxima')->first()
        ?? Platform::factory()->create(['alias' => 'maxima']);

    $organization = Organization::factory()->create();
    $organization->platforms()->syncWithoutDetaching([$platform->id]);

    $this->organization = $organization;

    $this->user = User::factory()->create([
        'type' => 'backoffice',
        'is_active' => true,
        'active_organization_id' => $organization->id,
    ]);
    $this->user->organizations()->attach($organization->id);

    app(PermissionRegistrar::class)
        ->setPermissionsTeamId($organization->id);
    Permission::firstOrCreate(['name' => 'update payment-requests']);
    $this->user->givePermissionTo('update payment-requests');

    $this->actingAs($this->user);

    $vendor = Vendor::factory()->create([
        'organization_id' => $organization->id,
    ]);
    $project = Project::factory()->create([
        'organization_id' => $organization->id,
    ]);
    $project->vendors()->attach($vendor->id);

    $this->pr = PaymentRequest::create([
        'organization_id' => $organization->id,
        'payee_id' => $vendor->id,
        'project_id' => $project->id,
        'creator_id' => $this->user->id,
        'code' => 'PRTEST'.uniqid(),
        'requestor' => 'Test Requestor',
        'type' => 're',
        'mop' => 'wt',
        'purpose' => 'Original purpose',
        'request_date' => now()->format('Y-m-d'),
        'req_payment_date' => now()->format('Y-m-d'),
        'total_amt' => 100,
    ]);

    $this->item = PaymentRequestItem::create([
        'organization_id' => $organization->id,
        'payment_request_id' => $this->pr->id,
        'name' => 'Test item',
        'amt' => 100,
        'purpose' => 'Original item purpose',
    ]);
});

test('saving a payment request does not add an updated activity entry', function () {
    $response = $this->patch(
        route('portal.backoffice.payment-requests.update', ['payment_request' => encrypt($this->pr->code)]),
        [
            'code_optional' => 'PR-001',
            'request_type' => 're',
            'mop' => 'wt',
            'status' => 'draft',
            'purpose' => 'Updated purpose',
            'requestor' => 'Test Requestor',
            'project_id' => $this->pr->project_id,
            'vendor_id' => $this->pr->payee_id,
            'request_date' => now()->format('Y-m-d'),
            'req_payment_date' => now()->format('Y-m-d'),
            'total_amt_breakdown_inp' => '100.00',
            'pr_item_group' => [
                [
                    'particular_id' => $this->item->id,
                    'expense_item' => 'Test item',
                    'expense_item_amt' => '100.00',
                    'expense_item_purpose' => 'Original item purpose',
                ],
            ],
        ]
    );

    $response->assertRedirect();

    expect(
        Activity::where('subject_type', PaymentRequest::class)
            ->where('subject_id', $this->pr->id)
            ->where('description', 'updated')
            ->count()
    )->toBe(0);
});
