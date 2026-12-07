<?php

use App\Models\OrgProfile;
use Carbon\Carbon;

afterEach(function () {
    Carbon::setTestNow();
});

test('fiscal year dates resolve the current occurrence from a month and day', function () {
    Carbon::setTestNow('2026-06-15');

    $profile = new OrgProfile(['fiscal_year_start' => '07-01']);

    $dates = $profile->fiscalYearDates();

    expect($dates['fiscal_year_start']->toDateString())->toBe('2025-07-01')
        ->and($dates['fiscal_year_end']->toDateString())->toBe('2026-06-30')
        ->and($profile->fiscalYearStartDate()?->toDateString())->toBe('2025-07-01');
});

test('fiscal year start rolls over to the next occurrence after the start date passes', function () {
    Carbon::setTestNow('2026-07-01');

    $profile = new OrgProfile(['fiscal_year_start' => '07-01']);

    $dates = $profile->fiscalYearDates();

    expect($dates['fiscal_year_start']->toDateString())->toBe('2026-07-01')
        ->and($dates['fiscal_year_end']->toDateString())->toBe('2027-06-30');
});

test('fiscal year start falls back safely when february 29 is not in the reference year', function () {
    Carbon::setTestNow('2025-03-01');

    $profile = new OrgProfile(['fiscal_year_start' => '02-29']);

    $dates = $profile->fiscalYearDates();

    expect($dates['fiscal_year_start']->toDateString())->toBe('2025-02-28')
        ->and($dates['fiscal_year_end']->toDateString())->toBe('2026-02-27');
});

test('fiscal year dates return null when fiscal year start is missing or invalid', function () {
    expect((new OrgProfile(['fiscal_year_start' => null]))->fiscalYearDates())->toBeNull()
        ->and((new OrgProfile(['fiscal_year_start' => 'invalid']))->fiscalYearDates())->toBeNull();
});
