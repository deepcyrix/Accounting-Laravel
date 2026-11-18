<?php

function auditTrailAlterSource(string $path): string
{
    $full = dirname(__DIR__, 3).'/'.$path;

    expect(is_file($full))->toBeTrue("Alter page missing at {$full}.");

    return (string) file_get_contents($full);
}

it('hidden review and signatory trails are requested for the four inflow orders', function (string $label, string $path) {
    $source = auditTrailAlterSource($path);

    expect($source)->toContain("'hideReviewTrail' => true")
        ->and($source)->toContain("'hideSignatoryTrail' => true");
})->with([
    ['sales-orders', 'resources/views/backoffice/sales-orders/alter.blade.php'],
    ['job-orders', 'resources/views/backoffice/job-orders/alter.blade.php'],
    ['acknowledgement-receipts', 'resources/views/backoffice/acknowledgement-receipts/alter.blade.php'],
    ['other-inflows', 'resources/views/backoffice/other-inflows/alter.blade.php'],
]);

it('other audit trail pages keep the review and signatory trails', function (string $label, string $path) {
    $source = auditTrailAlterSource($path);

    expect($source)->not->toContain('hideReviewTrail')
        ->and($source)->not->toContain('hideSignatoryTrail');
})->with([
    ['payment-requests', 'resources/views/backoffice/payment-requests/alter.blade.php'],
    ['sales-invoices', 'resources/views/backoffice/sales-invoices/alter.blade.php'],
    ['cash-advances', 'resources/views/backoffice/cash-advances/alter.blade.php'],
]);
