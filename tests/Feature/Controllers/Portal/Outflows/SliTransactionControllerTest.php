<?php

use App\Http\Requests\Outflows\SliTransactionStoreRequest;
use App\Imports\SliTransactionImport;
use App\Livewire\Outflows\SliTransactions\Table;
use App\Models\Organization;
use App\Models\Outflows\SliTransaction;
use App\Models\Platform;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Livewire\Livewire;

beforeEach(function () {
    config(['database.default' => 'mysql']);

    $this->organization = Organization::factory()->create();
    $platform = Platform::where('alias', 'maxima')->first()
        ?? Platform::factory()->create(['alias' => 'maxima']);
    $this->organization->platforms()->syncWithoutDetaching([$platform->id]);

    $this->user = User::factory()->create([
        'type' => 'backoffice',
        'is_active' => true,
        'active_organization_id' => $this->organization->id,
        'email_verified_at' => now(),
    ]);
    $this->user->organizations()->attach($this->organization->id);
    $this->actingAs($this->user);
});

function sliTransactionPayload(array $overrides = []): array
{
    return array_merge([
        'taxable_month' => '2026-11-01',
        'sequence_number' => 1,
        'import_entry_number' => 'IE-001',
        'assessment_release_date' => '2026-11-02',
        'registered_name' => 'Test Importer Inc.',
        'importation_date' => '2026-10-28',
        'country_of_origin' => 'Japan',
        'amount_total_landed_cost' => '1,250.00',
        'amount_dutiable_value' => '1,000.00',
        'amount_charges_before_release_from_customs' => '25.00',
        'amount_taxable_imports' => '900.00',
        'amount_exempt_imports' => '100.00',
        'amount_vat' => '108.00',
        'or_number' => 'OR-123',
        'vat_payment_date' => '2026-11-03',
    ], $overrides);
}

it('renders the SLI page with its Livewire table', function () {
    Storage::fake('sftp');

    $response = $this->get(route('portal.sli-transactions.index'))
        ->assertOk()
        ->assertSeeLivewire(Table::class)
        ->assertSee('Summary List of Imports')
        ->assertSee('dtheader');

    $this->assertMatchesRegularExpression(
        '/<input[^>]*type="date"[^>]*wire:model\.blur="createForm\.taxable_month"[^>]*>/s',
        $response->getContent()
    );
});

it('creates and updates SLI transaction rows through the Livewire table', function () {
    $component = Livewire::test(Table::class)
        ->set('createForm', sliTransactionPayload())
        ->call('create')
        ->assertHasNoErrors();

    $transaction = SliTransaction::organizationWide()->firstOrFail();
    expect($transaction->taxable_month->format('Y-m-d'))->toBe('2026-11-01');
    expect($transaction->amount_vat)->toBe('108.00');
    expect($transaction->creator_id)->toBe($this->user->id);
    expect($transaction->code)->toStartWith('SLI');

    $component
        ->set("updates.{$transaction->id}", sliTransactionPayload(['amount_vat' => '1,205.00']))
        ->call('update', $transaction->id)
        ->assertHasNoErrors();

    expect($transaction->fresh()->amount_vat)->toBe('1205.00');
});

it('generates SLI codes through the model observer and import path', function () {
    $import = new SliTransactionImport($this->organization->id, $this->user->id);
    $transaction = $import->model($import->prepareForValidation(sliTransactionPayload(), 1));
    $code = $transaction->code;

    $transaction->save();

    expect($code)->toStartWith('SLI')
        ->and($transaction->fresh()->code)->toBe($code);
});

it('deletes SLI transaction rows through the Livewire confirmation action', function () {
    $transaction = new SliTransaction(sliTransactionPayload([
        'amount_total_landed_cost' => '1250.00',
        'amount_dutiable_value' => '1000.00',
    ]));
    $transaction->organization_id = $this->organization->id;
    $transaction->creator_id = $this->user->id;
    $transaction->save();

    Livewire::test(Table::class)
        ->call('prepareDelete', $transaction->id)
        ->assertSet('selectedDeleteId', $transaction->id)
        ->call('deleteSelected')
        ->assertSet('selectedDeleteId', null);

    $this->assertSoftDeleted('sli_transactions', ['id' => $transaction->id]);
});

it('rejects negative amount values', function () {
    $validator = Validator::make(
        sliTransactionPayload(['amount_vat' => '-1.00']),
        (new SliTransactionStoreRequest)->rules()
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('amount_vat'))->toBeTrue();
});

it('requires a full date for taxable month', function () {
    $validator = Validator::make(
        sliTransactionPayload(['taxable_month' => '2026-11']),
        (new SliTransactionStoreRequest)->rules()
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('taxable_month'))->toBeTrue();
});

it('uses friendly field labels in create validation messages', function () {
    $component = Livewire::test(Table::class)
        ->set('createForm', [])
        ->call('create')
        ->assertHasErrors(['createForm.sequence_number']);

    expect($component->errors()->first('createForm.sequence_number'))
        ->toBe('The Sequence # field is required.');
});
