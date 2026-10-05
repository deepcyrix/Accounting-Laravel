<?php

$allOn = ['preparer' => true, 'reviewer' => true, 'approver' => true, 'receiver' => true];
$allOff = ['preparer' => false, 'reviewer' => false, 'approver' => false, 'receiver' => false];

it('returns the template when there are no overrides', function () use ($allOn) {
    expect(mergeStampConfig($allOn, null, true))->toBe($allOn);
});

it('applies overrides on top of the template', function () use ($allOn) {
    $result = mergeStampConfig($allOn, ['preparer' => false], true);

    expect($result['preparer'])->toBeFalse()
        ->and($result['reviewer'])->toBeTrue()
        ->and($result['approver'])->toBeTrue()
        ->and($result['receiver'])->toBeTrue();
});

it('ignores unknown override keys', function () use ($allOn) {
    $result = mergeStampConfig($allOn, ['nonsense' => false], true);

    expect(array_keys($result))->toBe(['preparer', 'reviewer', 'approver', 'receiver'])
        ->and($result)->toBe($allOn);
});

it('forces every field off when the switch is off', function () use ($allOn) {
    expect(mergeStampConfig($allOn, ['preparer' => true], false))->toBe([
        'preparer' => false, 'reviewer' => false, 'approver' => false, 'receiver' => false,
    ]);
});

it('coerces non-boolean override values to booleans', function () use ($allOn) {
    $result = mergeStampConfig($allOn, ['preparer' => '0', 'reviewer' => '1'], true);

    expect($result['preparer'])->toBeFalse()
        ->and($result['reviewer'])->toBeTrue();
});

it('maps approver type aliases onto config keys', function () {
    expect(documentStampTypeKey('preparer'))->toBe('preparer')
        ->and(documentStampTypeKey('reviewer'))->toBe('reviewer')
        ->and(documentStampTypeKey('reviewed_by'))->toBe('reviewer')
        ->and(documentStampTypeKey('approver'))->toBe('approver')
        ->and(documentStampTypeKey('receiver'))->toBe('receiver');
});

it('returns null for an unrecognised approver type', function () {
    expect(documentStampTypeKey('signatory'))->toBeNull();
});

it('returns null for a null approver type', function () {
    // approvables.type is nullable, and rows predating that column have type = NULL.
    expect(documentStampTypeKey(null))->toBeNull();
});

it('defaults every field on when the template is empty', function () {
    expect(mergeStampConfig([], null, true))->toBe([
        'preparer' => true, 'reviewer' => true, 'approver' => true, 'receiver' => true,
    ]);
});

it('falls back to on per key for a partial template', function () {
    $result = mergeStampConfig(['preparer' => false], null, true);

    expect($result['preparer'])->toBeFalse()
        ->and($result['reviewer'])->toBeTrue()
        ->and($result['approver'])->toBeTrue()
        ->and($result['receiver'])->toBeTrue();
});

it('does not query the database when the switch is off', function () {
    // No organization id is supplied, so an unshort-circuited implementation would
    // fall through to auser() and the PdfDocumentSetting query.
    expect(resolveStampConfig('sales_invoice', null, null, false))->toBe([
        'preparer' => false, 'reviewer' => false, 'approver' => false, 'receiver' => false,
    ]);
});

it('produces a different fingerprint per config and a stable one otherwise', function () use ($allOn, $allOff) {
    expect(stampConfigFingerprint($allOn))->not->toBe(stampConfigFingerprint($allOff))
        ->and(stampConfigFingerprint($allOn))->toBe(stampConfigFingerprint($allOn));
});

it('produces the same fingerprint regardless of key order', function () use ($allOn) {
    $reordered = ['reviewer' => true, 'preparer' => true, 'approver' => true, 'receiver' => true];

    expect(stampConfigFingerprint($reordered))->toBe(stampConfigFingerprint($allOn));
});

it('produces an eight character fingerprint', function () use ($allOn) {
    expect(strlen(stampConfigFingerprint($allOn)))->toBe(8);
});
