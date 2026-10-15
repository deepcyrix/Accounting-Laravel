<?php

use App\Models\Outflows\TelexVoucher;
use App\Models\StatusFlag;
use App\Models\Vendor;

test('generate preview flags vendor fields that are missing', function () {
    config(['database.default' => 'mysql']);

    $user = $this->signIn();
    $organizationId = $user->active_organization_id;

    // Complete vendor: has a TIN and an active address
    $complete = Vendor::factory()->create(['organization_id' => $organizationId, 'tin' => '123456789000']);
    $complete->addresses()->create([
        'type' => 'primary',
        'line' => '123 Main Street',
        'city' => 'Manila',
        'region' => 'Metro Manila',
        'country' => 'PH',
        'zip' => '1000',
        'is_active' => true,
    ]);

    // Incomplete vendor: no TIN, no address
    $incomplete = Vendor::factory()->create(['organization_id' => $organizationId, 'tin' => null]);

    $makeVoucher = function (int $vendorId, string $date) use ($user, $organizationId) {
        $voucher = TelexVoucher::create([
            'organization_id' => $organizationId,
            'creator_id' => $user->id,
            'date' => $date,
            'payee_id' => $vendorId,
            'total_amt' => 5000,
            'ewt' => 150,
        ]);
        $voucher->statusFlags()->save(new StatusFlag(['name' => 'approved']));

        return $voucher;
    };

    $voucherOne = $makeVoucher($complete->id, '2026-04-08');
    $voucherTwo = $makeVoucher($incomplete->id, '2026-04-15');

    $response = $this->withSession([
        'bir2307_moved_vouchers' => [
            'telex-vouchers:' . $voucherOne->id,
            'telex-vouchers:' . $voucherTwo->id,
        ],
    ])->get(route('portal.bir-forms.generate-preview'));

    $response->assertStatus(200);

    $forms = collect($response->json('forms'));

    // The complete vendor's form reports nothing missing
    $completeForm = $forms->firstWhere('vendor_id', $complete->id);
    expect($completeForm)->not->toBeNull()
        ->and($completeForm['missing_fields'])->toBe([]);

    // The incomplete vendor's form names exactly what is blank
    $incompleteForm = $forms->firstWhere('vendor_id', $incomplete->id);
    expect($incompleteForm)->not->toBeNull()
        ->and($incompleteForm['missing_fields'])->toBe(['Payee TIN', 'Payee Address']);

    // The global summary aggregates per missing field across unique vendors
    expect($response->json('missing_summary'))->toBe([
        'vendors_affected' => 1,
        'total_vendors' => 2,
        'fields' => [
            'Payee TIN' => 1,
            'Payee Address' => 1,
        ],
    ]);
});

test('generate preview reports no missing summary when every vendor is complete', function () {
    config(['database.default' => 'mysql']);

    $user = $this->signIn();
    $organizationId = $user->active_organization_id;

    $vendor = Vendor::factory()->create(['organization_id' => $organizationId, 'tin' => '123456789000']);
    $vendor->addresses()->create([
        'type' => 'primary',
        'line' => '456 Bonifacio Ave',
        'city' => 'Quezon City',
        'region' => 'Metro Manila',
        'country' => 'PH',
        'zip' => '1101',
        'is_active' => true,
    ]);

    $voucher = TelexVoucher::create([
        'organization_id' => $organizationId,
        'creator_id' => $user->id,
        'date' => '2026-04-08',
        'payee_id' => $vendor->id,
        'total_amt' => 5000,
        'ewt' => 150,
    ]);
    $voucher->statusFlags()->save(new StatusFlag(['name' => 'approved']));

    $response = $this->withSession([
        'bir2307_moved_vouchers' => ['telex-vouchers:' . $voucher->id],
    ])->get(route('portal.bir-forms.generate-preview'));

    $response->assertStatus(200);

    expect($response->json('forms.0.missing_fields'))->toBe([])
        ->and($response->json('missing_summary.vendors_affected'))->toBe(0)
        ->and($response->json('missing_summary.total_vendors'))->toBe(1);
});
