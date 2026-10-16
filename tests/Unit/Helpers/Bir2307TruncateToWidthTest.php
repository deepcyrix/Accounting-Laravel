<?php

use App\Helpers\BIR2307Helper;
use setasign\Fpdi\Fpdi;

// The payee/payor address rows start at x=12 and must stop before the ZIP
// boxes, which begin at x=191.14 on the template (minus a small gap).
const ADDR_MAX_W = BIR2307Helper::ADDR_MAX_W;

test('truncate_to_width leaves an address that fits unchanged', function () {
    $pdf = new Fpdi();
    $pdf->SetFont('Arial', '', 9);

    $address = '183 Balubad Road, Marahan II, Alfonso, Cavite';

    $result = BIR2307Helper::truncateToWidth($pdf, $address, ADDR_MAX_W);

    expect($result)->toBe($address);
});

test('truncate_to_width cuts a too-long address to the width with an ellipsis', function () {
    $pdf = new Fpdi();
    $pdf->SetFont('Arial', '', 9);

    $address = 'Unit 1204, One Meridian Tower, 218 Senator Gil Puyat Avenue, '
        . 'Salcedo Village, Barangay Bel-Air, Makati City, Metro Manila, Philippines 1229';

    $result = BIR2307Helper::truncateToWidth($pdf, $address, ADDR_MAX_W);

    expect($result)->not->toBe($address)
        ->and($result)->toEndWith('...')
        ->and($pdf->GetStringWidth($result))->toBeLessThanOrEqual(ADDR_MAX_W)
        // keeps the start of the address, which is the part with the street
        ->and($result)->toStartWith('Unit 1204');
});

test('truncate_to_width keeps an address exactly at the limit untouched', function () {
    $pdf = new Fpdi();
    $pdf->SetFont('Arial', '', 9);

    $address = '183 Balubad Road, Marahan II, Alfonso';
    // shrink the limit to just fit, so the boundary is exercised precisely
    $limit = $pdf->GetStringWidth($address);

    expect(BIR2307Helper::truncateToWidth($pdf, $address, $limit))->toBe($address);
});
