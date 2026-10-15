<?php

use App\Models\Activity;

function make2307Activity(array $properties = []): Activity
{
    $activity = new Activity();
    $activity->description = 'used in generating Grouped 2307 form';
    $activity->properties = array_merge([
        'organization_id' => 1,
        'group' => 'outflows',
        'approval_id' => null,
    ], $properties);
    $activity->created_at = now();

    return $activity;
}

test('activity log renders related voucher codes as bullets', function () {
    $html = view('_partials.displays.activity-log', [
        'activities' => collect([make2307Activity([
            'related_vouchers' => ['TV-000123', 'TV-000456'],
        ])]),
        'entity' => 'Telex Voucher',
    ])->render();

    expect($html)->toContain('has been used in generating Grouped 2307 form')
        ->toContain('TV-000123')
        ->toContain('TV-000456');
});

test('activity log without related vouchers renders no bullets', function () {
    $html = view('_partials.displays.activity-log', [
        'activities' => collect([make2307Activity()]),
        'entity' => 'Telex Voucher',
    ])->render();

    expect($html)->toContain('has been used in generating Grouped 2307 form')
        ->not->toContain('<li>');
});

test('middle and last activity entries also render related voucher codes', function () {
    $html = view('_partials.displays.activity-log', [
        'activities' => collect([
            make2307Activity(),
            make2307Activity(['related_vouchers' => ['TV-000111']]),
            make2307Activity(['related_vouchers' => ['TV-000222']]),
        ]),
        'entity' => 'Telex Voucher',
    ])->render();

    expect($html)->toContain('TV-000111')
        ->toContain('TV-000222')
        ->not->toContain('TV-000123');
});
