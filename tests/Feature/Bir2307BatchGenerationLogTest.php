<?php

use App\Models\Activity;
use App\Models\Outflows\TelexVoucher;
use App\Models\StatusFlag;
use App\Models\Vendor;

test('batch generation logs Bulk and Single activities per generated form', function () {
    config(['database.default' => 'mysql']);

    $user = $this->signIn();
    $organizationId = $user->active_organization_id;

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

    // Same vendor + same quarter => one form with 2 vouchers => Bulk
    $vendorA = Vendor::factory()->create(['organization_id' => $organizationId]);
    $bulkOne = $makeVoucher($vendorA->id, '2026-04-08');
    $bulkTwo = $makeVoucher($vendorA->id, '2026-04-20');

    // Different vendor => its own form with 1 voucher => Single
    $vendorB = Vendor::factory()->create(['organization_id' => $organizationId]);
    $single = $makeVoucher($vendorB->id, '2026-04-15');

    $response = $this->withSession([
        'bir2307_moved_vouchers' => [
            'telex-vouchers:' . $bulkOne->id,
            'telex-vouchers:' . $bulkTwo->id,
            'telex-vouchers:' . $single->id,
        ],
    ])->post(route('portal.bir-forms.generate'), [
        'mode' => 'grouped',
        'signatories' => [[
            'payee_representative' => 'Jane Doe',
            'payor_representative' => 'John Smith',
        ]],
    ]);

    $response->assertStatus(200);

    $activities = Activity::where('subject_type', TelexVoucher::class)
        ->whereIn('subject_id', [$bulkOne->id, $bulkTwo->id, $single->id])
        ->where('description', 'like', 'used in generating%2307 form')
        ->get()
        ->keyBy('subject_id');

    expect($activities)->toHaveCount(3);

    // The 2-voucher form: Bulk on both, related_vouchers = both codes
    foreach ([$bulkOne, $bulkTwo] as $voucher) {
        $activity = $activities->get($voucher->id);
        expect($activity->description)->toBe('used in generating Grouped 2307 form')
            ->and($activity->causer_id)->toBe($user->id)
            ->and($activity->properties['related_vouchers'])
            ->toBe([$bulkOne->code, $bulkTwo->code]);
    }

    // The 1-voucher form: Single, no related_vouchers
    $singleActivity = $activities->get($single->id);
    expect($singleActivity->description)->toBe('used in generating Single 2307 form')
        ->and($singleActivity->causer_id)->toBe($user->id)
        ->and($singleActivity->properties['related_vouchers'] ?? null)->toBeNull();
});
