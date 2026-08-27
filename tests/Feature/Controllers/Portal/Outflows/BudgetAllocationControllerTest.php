<?php

use App\Models\Organization;
use App\Models\OrganizationBranch;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\Vendor;

beforeEach(function () {
    config(['database.default' => 'mysql']);

    $this->signInClient();

    $this->organization = Organization::factory()->create();
    $this->vendor = Vendor::factory()->create(['organization_id' => $this->organization->id]);
    $this->branch = OrganizationBranch::create([
        'organization_id' => $this->organization->id,
        'branch_code' => '001',
        'name' => 'Head Office',
        'is_head_office' => true,
        'status' => 'active',
    ]);
});

test('budget allocation period stores and exposes organization_branch_id', function () {
    $period = BudgetAllocationPeriod::make([
        'organization_id' => $this->organization->id,
        'organization_branch_id' => $this->branch->id,
        'creator_id' => auth()->id(),
        'requestor' => 'Test Requestor',
        'purpose' => 'Test purpose',
        'period' => 'onetime',
        'start_date' => now(),
        'end_date' => now()->addDay(),
    ]);

    $period->vendor_id = $this->vendor->id;
    $period->save();

    expect($period->organization_branch_id)->toBe($this->branch->id);
    expect($period->organizationBranch->branch_code)->toBe('001');
    expect($period->branch_code)->toBe('001');
});
