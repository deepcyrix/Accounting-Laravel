<?php

it('falls back to the column default when the toggle is null', function () {
    // A null here means the column is absent or the predates it. It must read
    // as the declared default, not false - a plain cast would flip every
    // document type off and look like a bug in the stamp feature.
    expect(documentStampEnabled(null))->toBeTrue();
});

it('reads a stored toggle strictly', function () {
    expect(documentStampEnabled(0))->toBeFalse()
        ->and(documentStampEnabled(1))->toBeTrue()
        ->and(documentStampEnabled(false))->toBeFalse()
        ->and(documentStampEnabled(true))->toBeTrue();
});

it('falls back to the supplied default when the bulk switch is absent', function () {
    expect(stampOptionsFromFlatKeys([], true)['enabled'])->toBeTrue()
        ->and(stampOptionsFromFlatKeys([], false)['enabled'])->toBeFalse();
});

it('prefers the posted switch over the supplied default', function () {
    expect(stampOptionsFromFlatKeys(['stamp' => '0'], true)['enabled'])->toBeFalse()
        ->and(stampOptionsFromFlatKeys(['stamp' => '1'], false)['enabled'])->toBeTrue();
});

it('reads field overrides independently of the switch default', function () {
    $parsed = stampOptionsFromFlatKeys(['stamp_approver' => '0'], true);

    expect($parsed['enabled'])->toBeTrue()
        ->and($parsed['overrides'])->toBe(['approver' => false]);
});

it('converts a posted switch to a real boolean', function () {
    expect(normalizeStampFlatKeys(['stamp' => '0'])['stamp'])->toBeFalse()
        ->and(normalizeStampFlatKeys(['stamp' => '1'])['stamp'])->toBeTrue();
});

it('leaves the switch absent when it was not posted', function () {
    // Absence must survive so the per-document-type default can still apply.
    // Injecting a value here would make the global toggle unreachable.
    expect(normalizeStampFlatKeys([]))->not->toHaveKey('stamp');
});

it('normalises field values while leaving the switch absent', function () {
    $normalized = normalizeStampFlatKeys(['stamp_approver' => '0']);

    expect($normalized)->not->toHaveKey('stamp')
        ->and($normalized['stamp_approver'])->toBeFalse();
});

it('still strips the retired pre-template switch name', function () {
    expect(normalizeStampFlatKeys(['include_document_stamp' => '1']))
        ->not->toHaveKey('include_document_stamp');
});
