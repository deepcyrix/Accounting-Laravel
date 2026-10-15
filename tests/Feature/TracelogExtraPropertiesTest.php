<?php

use App\Models\Organization;

test('tracelog merges extra properties into the activity row', function () {
    config(['database.default' => 'mysql']);

    $this->signIn();
    $organization = Organization::factory()->create();

    tracelog($organization, 'used in generating Grouped 2307 form', 0, null, [
        'related_vouchers' => ['TV-000123', 'TV-000456'],
    ]);

    $activity = \App\Models\Activity::where('subject_type', Organization::class)
        ->where('subject_id', $organization->id)
        ->latest('id')
        ->first();

    expect($activity)->not->toBeNull()
        ->and($activity->description)->toBe('used in generating Grouped 2307 form')
        ->and($activity->properties['related_vouchers'])->toBe(['TV-000123', 'TV-000456'])
        ->and($activity->properties['organization_id'])->toBe(auser()->active_organization_id);
});
