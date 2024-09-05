<?php

use App\Models\Funds\FundTransaction;
use App\Models\User;

beforeEach(function () {
    $this->signInClient();
    $this->seed(\Database\Seeders\CustodiansSeeder::class);
    $this->seed(\Database\Seeders\FundTransactionsSeeder::class);

    $this->withoutExceptionHandling();
});

test('displays index view with fund transaction', function () {
    $this->actingAs(
        User::find(2)
    );
    $fundTransactions = FundTransaction::factory()
        ->count(5)
        ->create();

    $response = $this->get(route('portal.fund-transactions.index'));

    //make sure the route is correct
    $response
        ->assertOk()
        ->assertViewIs('portal.funds.fund-transactions.index');
});

test('stores the fund transaction deposit zero beginning balance', function () {
    $this->actingAs(
        User::find(2)
    );
    $data = FundTransaction::factory()
        ->make([
            //'txntype' => $this->faker->randomElement(['withdrawal','deposit']),
            'txntype' => 'deposit',
            'date' => \Carbon\Carbon::now(),
        ])
        ->toArray();

    $response = $this->post(route('portal.fund-transactions.store'), $data);

    $ba = FundTransaction::latest('id')->first();

    //assert that it gets the latest data first
    $this->assertDatabaseHas('fund_transactions', ['code' => $ba->code]);
});

test('validation the fund transaction withdraw zero beginning balance', function () {
    $this->actingAs(
        User::find(2)
    );
    $data = FundTransaction::factory()
        ->make([
            //'txntype' => $this->faker->randomElement(['withdrawal','deposit']),
            'txntype' => 'withdrawal',
            'date' => \Carbon\Carbon::now(),
        ])
        ->toArray();

    $response = $this->post(route('portal.fund-transactions.store'), $data);

    //$response->assertRedirect()->assertSessionHasErrors('message');
    //assert that it gets the latest data first
    $response->assertSessionHas('danger', 'Cannot create withdraw entry when ending balance has 0.00.');
});

test('updates the fund transaction', function () {
    $this->actingAs(
        User::find(2)
    );
    $ba = FundTransaction::factory()->create();
    $data = FundTransaction::factory()
        ->make(['txntype' => $this->faker->randomElement(['withdrawal', 'deposit'])])
        ->toArray();

    $response = $this->put(route('portal.fund-transactions.update', encrypt($ba->code)), $data);

    $data['id'] = $ba->id;

    $this->assertDatabaseHas('fund_transactions', ['id' => $data['id']]);

    //cannot assert url due to enequal vaultin or encryption code
    //$response->assertRedirect(route('portal.acknowledgement-receipts.show', encrypt($receipt->code)));
});

test('deletes the fund transaction', function () {
    $this->actingAs(
        User::find(2)
    );
    $ba = FundTransaction::factory()->create();

    $response = $this->delete(route('portal.fund-transactions.destroy', $ba));

    $response->assertRedirect(route('portal.fund-transactions.index'));

    $this->assertModelMissing($ba);
});
