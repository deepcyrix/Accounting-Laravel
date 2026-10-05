<?php

use Illuminate\Http\Request;

it('defaults the stamp switch to on when the param is absent', function () {
    $options = getPdfRequestOptions(Request::create('/pdf'), null);

    expect($options['stamp'])->toBeTrue();
});

it('honours an explicit stamp off', function () {
    $options = getPdfRequestOptions(Request::create('/pdf?stamp=0'), null);

    expect($options['stamp'])->toBeFalse();
});

it('does not confuse an explicit off with an absent param', function () {
    $off = getPdfRequestOptions(Request::create('/pdf?stamp=0'), null);
    $absent = getPdfRequestOptions(Request::create('/pdf'), null);

    expect($off['stamp'])->not->toBe($absent['stamp']);
});

it('forces every field off when the switch is off', function () {
    $options = getPdfRequestOptions(
        Request::create('/pdf?stamp=0&stamp_preparer=1&stamp_reviewer=1'),
        null
    );

    expect($options['stampConfig'])->toBe([
        'preparer' => false, 'reviewer' => false, 'approver' => false, 'receiver' => false,
    ]);
});

it('reads field overrides off the query string', function () {
    $options = getPdfRequestOptions(
        Request::create('/pdf?stamp=1&stamp_approver=0'),
        null
    );

    expect($options['stampConfig']['approver'])->toBeFalse();
});

it('returns a fingerprint alongside the config', function () {
    $options = getPdfRequestOptions(Request::create('/pdf?stamp=1'), null);

    expect($options['stampFingerprint'])->toBeString()->not->toBeEmpty();
});
