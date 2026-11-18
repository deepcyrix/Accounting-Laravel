<?php

use App\Models\Activity;
use App\Models\Organization;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use App\Models\Platform;
use App\Models\User;
use App\Models\Vendor;

beforeEach(function () {
    config(['database.default' => 'mysql']);

    $platform = Platform::where('alias', 'maxima')->first()
        ?? Platform::factory()->create(['alias' => 'maxima']);

    $organization = Organization::factory()->create();
    $organization->platforms()->syncWithoutDetaching([$platform->id]);
    $this->organization = $organization;

    $this->user = User::factory()->create([
        'type' => 'backoffice',
        'is_active' => true,
        'active_organization_id' => $organization->id,
    ]);
    $this->user->organizations()->attach($organization->id);
    $this->actingAs($this->user);

    $this->reviewer = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->reviewer->organizations()->attach($organization->id);

    $this->approver = User::factory()->create(['active_organization_id' => $organization->id]);
    $this->approver->organizations()->attach($organization->id);
});

function outflowAuditPayload($test, string $status, string $activity): array
{
    return [
        'status' => $status,
        'reviewer' => [$test->reviewer->id],
        'reviewer_notified_on' => [null],
        'reviewer_assignee_id' => [''],
        'approver' => [$test->approver->id],
        'approver_notified_on' => [null],
        'approver_assignee_id' => [''],
        'history_id' => [''],
        'history_reviewer' => [$test->reviewer->id],
        'history_reviewed_on' => [now()->format('Y-m-dTH:i')],
        'history_decision' => ['reviewed'],
        'history_description' => ['Reviewed once'],
        'signatory_id' => [''],
        'signatory_type' => ['preparer'],
        'signatory_user_id' => [$test->user->id],
        'signatory_date_approved' => [now()->format('Y-m-dTH:i')],
        'signatory_code' => [''],
        'activity_id' => [''],
        'activity_created_at' => [now()->format('Y-m-dTH:i')],
        'activity_causer_id' => [$test->user->id],
        'activity_description' => [$activity],
    ];
}

function assertOutflowUnifiedSave($test, $model, string $prefix, string $status, string $activity): void
{
    $response = $test->put(
        route($prefix.'.audit-trail.update', encrypt($model->code)),
        outflowAuditPayload($test, $status, $activity)
    );

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Audit trail saved.');

    $model->unsetRelation('statusFlags');
    $model->unsetRelation('latestStatus');

    expect($model->currentStatus()?->name)->toBe($status)
        ->and($model->assignees()->count())->toBe(2)
        ->and($model->reviews()->where('decision', 'reviewed')->count())->toBe(1)
        ->and($model->approvers()->where('type', 'preparer')->count())->toBe(1)
        ->and(
            Activity::where('subject_type', get_class($model))
                ->where('subject_id', $model->id)
                ->where('description', $activity)
                ->count()
        )->toBe(1);
}

function makeAdvance(string $class, $test)
{
    return $class::forceCreate([
        'organization_id' => $test->organization->id,
        'creator_id' => $test->user->id,
        'request_date' => now()->format('Y-m-d'),
        'requestor' => 'Trail test',
        'purpose' => 'Trail test',
    ]);
}

it('saves everything in one unified audit trail save for cash advances', function () {
    $advance = makeAdvance(CashAdvance::class, $this);

    assertOutflowUnifiedSave($this, $advance, 'portal.backoffice.cash-advances', 'submitted', 'drafted');
});

it('saves everything in one unified audit trail save for project cash advances', function () {
    $advance = makeAdvance(ProjectCashAdvance::class, $this);

    assertOutflowUnifiedSave($this, $advance, 'portal.backoffice.project-cash-advances', 'submitted', 'drafted');
});

function makeVoucher(string $class, $test)
{
    $payee = Vendor::factory()->create(['organization_id' => $test->organization->id]);

    $attributes = [
        'organization_id' => $test->organization->id,
        'creator_id' => $test->user->id,
        'payee_id' => $payee->id,
        'date' => now()->format('Y-m-d'),
        'total_amt' => 100,
    ];

    if ($class === PettyCashVoucher::class) {
        $attributes['payor'] = $test->user->id;
    }

    return $class::forceCreate($attributes);
}

it('saves everything in one unified audit trail save for cash vouchers', function () {
    $voucher = makeVoucher(CashVoucher::class, $this);

    assertOutflowUnifiedSave($this, $voucher, 'portal.backoffice.cash-vouchers', 'submitted', 'drafted');
});

it('saves everything in one unified audit trail save for check vouchers', function () {
    $voucher = makeVoucher(CheckVoucher::class, $this);

    assertOutflowUnifiedSave($this, $voucher, 'portal.backoffice.check-vouchers', 'submitted', 'drafted');
});

it('saves everything in one unified audit trail save for petty cash vouchers', function () {
    $voucher = makeVoucher(PettyCashVoucher::class, $this);

    assertOutflowUnifiedSave($this, $voucher, 'portal.backoffice.petty-cash-vouchers', 'submitted', 'drafted');
});

it('saves everything in one unified audit trail save for telex vouchers', function () {
    $voucher = makeVoucher(TelexVoucher::class, $this);

    assertOutflowUnifiedSave($this, $voucher, 'portal.backoffice.telex-vouchers', 'submitted', 'drafted');
});

it('saves everything in one unified audit trail save for disbursement vouchers', function () {
    $voucher = makeVoucher(Voucher::class, $this);

    assertOutflowUnifiedSave($this, $voucher, 'portal.backoffice.vouchers', 'submitted', 'drafted');
});

it('backoffice document data save creates no document activity trail entry for cash advances', function () {
    $advance = makeAdvance(CashAdvance::class, $this);
    $advance->statusFlags()->create(['name' => 'draft', 'creator_id' => $this->user->id]);

    $before = Activity::where('subject_type', CashAdvance::class)
        ->where('subject_id', $advance->id)->count();

    $response = $this->patch(
        route('portal.backoffice.cash-advances.update', encrypt($advance->code)),
        [
            'requestor' => 'Updated Requestor',
            'status' => 'draft',
            'budget_amt' => '123.45',
            'purpose' => 'Updated purpose',
            'request_date' => now()->format('Y-m-d'),
        ]
    );

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    expect(
        Activity::where('subject_type', CashAdvance::class)
            ->where('subject_id', $advance->id)->count()
    )->toBe($before)
        ->and($advance->fresh()->purpose)->toBe('Updated purpose');
});

it('backoffice document data save creates no document activity trail entry for cash vouchers', function () {
    $voucher = makeVoucher(CashVoucher::class, $this);
    $voucher->statusFlags()->create(['name' => 'draft', 'creator_id' => $this->user->id]);

    $before = Activity::where('subject_type', CashVoucher::class)
        ->where('subject_id', $voucher->id)->count();

    $response = $this->patch(
        route('portal.backoffice.cash-vouchers.update', encrypt($voucher->code)),
        [
            'request_date' => now()->format('Y-m-d'),
            'vendor_id' => $voucher->payee_id,
            'status' => 'draft',
            'total_amt' => '123.45',
            'subtotal_amount' => '123.45',
            'subtotal_sales' => '123.45',
            'vat_sales' => '0.00',
            'vat_zero_rated' => '0.00',
            'vat_exempt' => '0.00',
            'non_vat' => '123.45',
            'vat' => '0.00',
            'less_adjustment' => '0.00',
            'total_lewt' => '0.00',
            'receiver' => 'Receiver Name',
            'cv_item_group' => [
                ['particular_item' => 'Office supplies', 'particular_amt' => '123.45', 'vat_type' => 'vatable'],
            ],
        ]
    );

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    expect(
        Activity::where('subject_type', CashVoucher::class)
            ->where('subject_id', $voucher->id)->count()
    )->toBe($before)
        ->and($voucher->fresh()->total_amt)->toEqualWithDelta(123.45, 0.001);
});

it('deletes reviewed trail history when removed from unified cash advance audit trail save', function () {
    $advance = makeAdvance(CashAdvance::class, $this);
    $prefix = 'portal.backoffice.cash-advances';

    $this->put(
        route($prefix.'.audit-trail.update', encrypt($advance->code)),
        outflowAuditPayload($this, 'submitted', 'drafted')
    )->assertSessionHas('success', 'Audit trail saved.');

    expect($advance->reviews()->where('decision', 'reviewed')->count())->toBe(1);

    $this->put(
        route($prefix.'.audit-trail.update', encrypt($advance->code)),
        array_merge(outflowAuditPayload($this, 'submitted', 'drafted'), [
            'review_trail_present' => '1',
            'history_id' => [],
            'history_reviewer' => [],
            'history_reviewed_on' => [],
            'history_decision' => [],
            'history_description' => [],
        ])
    )->assertSessionHas('success', 'Audit trail saved.');

    expect($advance->fresh()->reviews()->count())->toBe(0);
});
