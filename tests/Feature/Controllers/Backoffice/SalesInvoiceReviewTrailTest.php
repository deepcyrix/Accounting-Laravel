<?php

use App\Models\Core\Assignee;
use App\Models\Inflows\Invoice;
use App\Models\Organization;
use App\Models\Platform;
use App\Models\User;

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

    $this->reviewer = User::factory()->create([
        'active_organization_id' => $organization->id,
    ]);
    $this->reviewer->organizations()->attach($organization->id);

    $this->invoice = Invoice::factory()->organization($organization->id)->create();
});

function postReviewTrail($test, array $data)
{
    return $test->post(
        route('portal.backoffice.sales-invoices.review-trail', encrypt($test->invoice->code)),
        $data
    );
}

test('rejects saving the same user as both reviewer and approver', function () {
    $response = postReviewTrail($this, [
        'reviewer' => [$this->reviewer->id],
        'reviewer_notified_on' => [null],
        'reviewer_assignee_id' => [''],
        'approver' => [$this->reviewer->id],
        'approver_notified_on' => [null],
        'approver_assignee_id' => [''],
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('error');
    expect(session('error'))->toContain('The same user cannot be assigned as both Reviewer and Approver');

    expect(
        Assignee::where('assigneable_type', Invoice::class)
            ->where('assigneable_id', $this->invoice->id)
            ->where('organization_id', $this->organization->id)
            ->whereIn('type', ['reviewer', 'approver'])
            ->count()
    )->toBe(0);
});

test('saves assignees when reviewer and approver are different users', function () {
    $approver = User::factory()->create([
        'active_organization_id' => $this->organization->id,
    ]);
    $approver->organizations()->attach($this->organization->id);

    $response = postReviewTrail($this, [
        'reviewer' => [$this->reviewer->id],
        'reviewer_notified_on' => [null],
        'reviewer_assignee_id' => [''],
        'approver' => [$approver->id],
        'approver_notified_on' => [null],
        'approver_assignee_id' => [''],
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Assignees saved.');

    expect(
        Assignee::where('assigneable_type', Invoice::class)
            ->where('assigneable_id', $this->invoice->id)
            ->where('organization_id', $this->organization->id)
            ->whereIn('type', ['reviewer', 'approver'])
            ->count()
    )->toBe(2);
});
