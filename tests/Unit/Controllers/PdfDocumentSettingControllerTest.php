<?php

use App\Http\Controllers\Core\Settings\PdfDocumentSettingController;
use Illuminate\Http\Request;

function stampSaveRequest(array $overrides = []): Request
{
    return Request::create('/pdf-document-settings', 'POST', array_merge([
        'documentType' => 'sales-invoices',
    ], $overrides));
}

it('keeps stamp field selections when they are all ticked', function () {
    $attributes = (new PdfDocumentSettingController)->stampFieldAttributes(
        stampSaveRequest([
            'show_prepared_by' => '1',
            'show_reviewed_by' => '1',
            'show_approved_by' => '1',
        ])
    );

    expect($attributes['show_prepared_by'])->toBeTrue()
        ->and($attributes['show_reviewed_by'])->toBeTrue()
        ->and($attributes['show_approved_by'])->toBeTrue();
});

it('keeps stamp field deselections regardless of any other flag', function () {
    $attributes = (new PdfDocumentSettingController)->stampFieldAttributes(
        stampSaveRequest([
            'show_manual_approver' => '1',
        ])
    );

    expect($attributes['show_prepared_by'])->toBeFalse()
        ->and($attributes['show_reviewed_by'])->toBeFalse()
        ->and($attributes['show_approved_by'])->toBeFalse()
        ->and($attributes['show_received_by'])->toBeFalse()
        ->and($attributes['show_manual_approver'])->toBeTrue();
});

it('reads each stamp field independently of the others', function () {
    $attributes = (new PdfDocumentSettingController)->stampFieldAttributes(
        stampSaveRequest([
            'show_received_by' => '1',
        ])
    );

    expect($attributes['show_received_by'])->toBeTrue()
        ->and($attributes['show_prepared_by'])->toBeFalse()
        ->and($attributes['show_approved_by'])->toBeFalse();
});

it('persists only stamp fields and no on/off flag', function () {
    $attributes = (new PdfDocumentSettingController)->stampFieldAttributes(
        stampSaveRequest(['documentType' => 'sales-invoices'])
    );

    expect(array_keys($attributes))->toBe([
        'show_prepared_by',
        'show_reviewed_by',
        'show_approved_by',
        'show_received_by',
        'show_manual_approver',
    ]);
});
