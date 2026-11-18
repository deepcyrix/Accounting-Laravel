<?php

use App\Models\Customer;
use App\Models\Inflows\SalesOrder;
use App\Models\Organization;
use App\Models\Platform;
use App\Models\Project;
use App\Models\User;
use App\Support\BackofficeChecklist\SalesOrderChecklist;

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

    $customer = Customer::factory()->create(['organization_id' => $organization->id]);
    $project = Project::factory()->create(['organization_id' => $organization->id]);

    $this->entry = SalesOrder::create([
        'organization_id' => $organization->id,
        'customer_id' => $customer->id,
        'project_id' => $project->id,
        'creator_id' => $this->user->id,
        'code' => 'SOTEST'.uniqid(),
        'category' => 'sales',
        'date' => now()->format('Y-m-d'),
        'amount' => 100,
    ]);
});

function soChecklistMap(array $items): array
{
    return collect($items)
        ->mapWithKeys(fn ($item) => [$item['label'] => $item['checked']])
        ->all();
}

it('builds two sales order activity checklist groups with checked states', function () {
    tracelog($this->entry, 'drafted');
    tracelog($this->entry, 'sent to client for review');
    tracelog($this->entry, 'marked approved by client');
    tracelog($this->entry, 'uploaded with form file');

    $checklists = SalesOrderChecklist::build($this->entry, 'Approved by client');

    expect(soChecklistMap($checklists['activity_flow']))->toBe([
        'Drafted' => true,
        'Sent to client' => true,
        'Approved by client' => true,
        'With invoice' => false,
        'Fulfilled' => false,
    ])
        ->and(soChecklistMap($checklists['activity_optional']))->toBe([
            'Uploaded with form file' => true,
            'Deleted' => false,
            'Restored' => false,
            'Unlinked to related invoice' => false,
        ]);
});
