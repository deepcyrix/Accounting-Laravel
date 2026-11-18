<?php

use App\Models\Organization;
use App\Models\Outflows\PaymentRequest;
use App\Models\Platform;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Models\User;
use App\Models\Vendor;
use App\Support\BackofficeChecklist\PaymentRequestChecklist;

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
    $this->actingAs($this->user);

    $vendor = Vendor::factory()->create(['organization_id' => $organization->id]);
    $project = Project::factory()->create(['organization_id' => $organization->id]);

    $this->pr = PaymentRequest::create([
        'organization_id' => $organization->id,
        'payee_id' => $vendor->id,
        'project_id' => $project->id,
        'creator_id' => $this->user->id,
        'code' => 'PRTEST'.uniqid(),
        'requestor' => 'Test Requestor',
        'type' => 're',
        'mop' => 'wt',
        'purpose' => 'Checklist class test',
        'request_date' => now()->format('Y-m-d'),
        'req_payment_date' => now()->format('Y-m-d'),
        'total_amt' => 100,
    ]);

    $this->statusFlags = [];
});

function setPrStatus($model, string $status): void
{
    $model->statusFlags()->save(StatusFlag::create([
        'name' => $status,
        'remarks' => null,
        'creator_id' => $model->creator_id,
    ]));

    $model->unsetRelation('statusFlags');
    $model->unsetRelation('latestStatus');
}

function prChecklistMap(array $items): array
{
    return collect($items)
        ->mapWithKeys(fn ($item) => [$item['label'] => $item['checked']])
        ->all();
}

it('builds two activity checklist groups with checked states', function () {
    setPrStatus($this->pr, 'Approved');
    tracelog($this->pr, 'drafted');
    tracelog($this->pr, 'saved for approval');
    tracelog($this->pr, 'uploaded with EWT document');

    $checklists = PaymentRequestChecklist::build($this->pr, 'Approved');

    expect(prChecklistMap($checklists['activity_flow']))->toBe([
        'Drafted' => true,
        'Save for approval' => true,
        'Marked reviewed' => false,
        'Marked approved' => false,
        'Closed' => false,
    ])
        ->and(prChecklistMap($checklists['activity_optional']))->toBe([
            'Uploaded with bank/wire transfer document' => false,
            'Uploaded with EWT document' => true,
            'Linked a cash advance' => false,
            'Attached document' => false,
            'Removed document' => false,
            'Deleted' => false,
            'Restored' => false,
        ]);
});
