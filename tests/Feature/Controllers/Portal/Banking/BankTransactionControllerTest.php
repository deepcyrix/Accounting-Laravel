<?php

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;

beforeEach(function () {
    $this->signInClient();
    $this->seed(\Database\Seeders\AccountTypeSeeder::class);
    BankAccount::factory()
        ->count(20)
        ->create();

    $this->withoutExceptionHandling();
});

test('displays index view with bank transaction', function () {
    $bankTransactions = BankTransaction::factory()
        ->count(5)
        ->create();

    $response = $this->get(route('portal.bank-transactions.index'));

    //make sure the route is correct
    $response
        ->assertOk()
        ->assertViewIs('portal.banking.transactions.index');
});

test('stores the bank transaction deposit zero beginning balance', function () {
    $data = BankTransaction::factory()
        ->make([
            //'txntype' => $this->faker->randomElement(['withdrawal','deposit']),
            'txntype' => 'deposit',
            'date' => \Carbon\Carbon::now(),
        ])
        ->toArray();

    $response = $this->post(route('portal.bank-transactions.store'), $data);

    $ba = BankTransaction::latest('id')->first();

    //assert that it gets the latest data first
    $this->assertDatabaseHas('bank_transactions', ['code' => $ba->code]);
});

test('stores the bank transaction withdraw zero beginning balance', function () {
    $data = BankTransaction::factory()
        ->make([
            //'txntype' => $this->faker->randomElement(['withdrawal','deposit']),
            'txntype' => 'withdrawal',
            'date' => \Carbon\Carbon::now(),
        ])
        ->toArray();

    $response = $this->post(route('portal.bank-transactions.store'), $data);

    //$response->assertRedirect()->assertSessionHasErrors('message');
    //assert that it gets the latest data first
    $response->assertSessionHas('danger', 'Cannot create withdraw entry when ending balance has 0.00.');
});

test('updates the bank transaction', function () {
    $ba = BankTransaction::factory()->create();
    $data = BankTransaction::factory()
        ->make(['txntype' => $this->faker->randomElement(['withdrawal', 'deposit'])])
        ->toArray();

    $response = $this->put(route('portal.bank-transactions.update', encrypt($ba->code)), $data);

    $data['id'] = $ba->id;

    $this->assertDatabaseHas('bank_transactions', ['id' => $data['id']]);

    //cannot assert url due to enequal vaultin or encryption code
    //$response->assertRedirect(route('portal.acknowledgement-receipts.show', encrypt($receipt->code)));
});

test('deletes the bank transaction', function () {
    $ba = BankTransaction::factory()->create();

    $response = $this->delete(route('portal.bank-transactions.destroy', $ba));

    $response->assertRedirect(route('portal.bank-transactions.index'));

    $this->assertModelMissing($ba);
});
