<?php

use App\Models\Activity;
use App\Models\Outflows\TelexVoucher;
use App\Models\Permission;
use App\Models\Vendor;

test('generating a single 2307 from the voucher page logs a Single activity', function () {
    config(['database.default' => 'mysql']);

    $user = $this->signIn();
    app(\Spatie\Permission\PermissionRegistrar::class)
        ->setPermissionsTeamId($user->active_organization_id);
    Permission::firstOrCreate(['name' => 'view telex-vouchers', 'guard_name' => 'web']);
    $user->givePermissionTo('view telex-vouchers');

    $organizationId = $user->active_organization_id;
    $vendor = Vendor::factory()->create(['organization_id' => $organizationId]);

    $voucher = TelexVoucher::create([
        'organization_id' => $organizationId,
        'creator_id' => $user->id,
        'date' => now()->format('Y-m-d'),
        'payee_id' => $vendor->id,
        'total_amt' => 5000,
        'ewt' => 150,
    ]);

    $response = $this->get(route('portal.telex-vouchers.generateBir2307', [
        'cipher' => encrypt($voucher->code),
        'date' => now()->format('Y-m-d'),
        'payee_representative' => 'Jane Doe',
        'payor_representative' => 'John Smith',
    ]));

    $response->assertStatus(200);

    $activity = Activity::where('subject_type', TelexVoucher::class)
        ->where('subject_id', $voucher->id)
        ->where('description', 'used in generating Single 2307 form')
        ->latest('id')
        ->first();

    expect($activity)->not->toBeNull()
        ->and($activity->causer_id)->toBe($user->id)
        ->and($activity->properties['related_vouchers'] ?? null)->toBeNull();
});
