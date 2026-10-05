<?php

it('offers the switch plus preparer/reviewer/approver for a standard document type', function () {
    $options = buildStampExportOptions('cash-vouchers', [
        'preparer' => true, 'reviewer' => false, 'approver' => true, 'receiver' => true,
    ], false);

    expect(array_keys($options))->toBe([
        'stamp', 'stamp_preparer', 'stamp_reviewer', 'stamp_approver',
    ]);
});

it('offers received by instead of reviewer/approver for acknowledgments', function () {
    $options = buildStampExportOptions('acknowledgment-receipts', [
        'preparer' => true, 'reviewer' => true, 'approver' => true, 'receiver' => false,
    ], true);

    expect(array_keys($options))->toBe(['stamp', 'stamp_preparer', 'stamp_receiver']);
});

it('marks only the switch as a switch control', function () {
    $options = buildStampExportOptions('vouchers', [
        'preparer' => true, 'reviewer' => true, 'approver' => true, 'receiver' => true,
    ], true);

    expect($options['stamp']['switch'])->toBeTrue()
        ->and($options['stamp_preparer'])->not->toHaveKey('switch')
        ->and($options['stamp_approver'])->not->toHaveKey('switch');
});

it('pre-fills each field from the template', function () {
    $options = buildStampExportOptions('vouchers', [
        'preparer' => true, 'reviewer' => false, 'approver' => false, 'receiver' => true,
    ], true);

    expect($options['stamp_preparer']['default'])->toBeTrue()
        ->and($options['stamp_reviewer']['default'])->toBeFalse()
        ->and($options['stamp_approver']['default'])->toBeFalse();
});

it('takes the switch default from the settings toggle', function () {
    $template = ['preparer' => true, 'reviewer' => true, 'approver' => true, 'receiver' => true];

    expect(buildStampExportOptions('vouchers', $template, false)['stamp']['default'])->toBeFalse()
        ->and(buildStampExportOptions('vouchers', $template, true)['stamp']['default'])->toBeTrue();
});

it('labels the fields for the export modal', function () {
    $options = buildStampExportOptions('acknowledgment-receipts', [
        'preparer' => true, 'reviewer' => true, 'approver' => true, 'receiver' => true,
    ], true);

    expect($options['stamp']['label'])->toBe('Include Document Stamp')
        ->and($options['stamp_preparer']['label'])->toBe('Prepared by')
        ->and($options['stamp_receiver']['label'])->toBe('Received by');
});