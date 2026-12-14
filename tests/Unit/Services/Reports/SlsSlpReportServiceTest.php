<?php

use App\Services\Reports\SlsSlpReportService;

it('excludes entries missing a TIN or address and reports their count', function () {
    $report = (new SlsSlpReportService)->partitionCompleteEntries(collect([
        ['sequence_no' => 1, 'tin' => '123456789', 'address' => 'Main St., Manila'],
        ['sequence_no' => 2, 'tin' => '', 'address' => 'Main St., Manila'],
        ['sequence_no' => 3, 'tin' => '987654321', 'address' => ''],
        ['sequence_no' => 4, 'tin' => '  ', 'address' => '   '],
        ['sequence_no' => 5, 'tin' => '111222333', 'address' => 'Makati City'],
    ]));

    expect($report['rows']->pluck('sequence_no')->all())->toBe([1, 5])
        ->and($report['incomplete_rows']->pluck('sequence_no')->all())->toBe([2, 3, 4])
        ->and($report['incomplete_rows']->pluck('missing_fields')->all())->toBe([
            ['TIN'],
            ['Address'],
            ['TIN', 'Address'],
        ])
        ->and($report['incomplete_count'])->toBe(3);
});
