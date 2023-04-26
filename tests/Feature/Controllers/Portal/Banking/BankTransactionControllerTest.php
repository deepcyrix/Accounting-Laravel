<?php

namespace Tests\Feature\Controllers\Portal\Banking;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Testing\File;
use Illuminate\Http\Testing\FileFactory;
use Tests\TestCase;

class BankTransactionControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // $this->actingAs(
        //     so::factory()->create(['email' => 'admin@admin.com'])
        // );

        $this->signInClient();
        $this->seed(\Database\Seeders\AccountTypeSeeder::class);
        BankAccount::factory()
            ->count(20)
            ->create();

        $this->withoutExceptionHandling();
    }

    public function test_displays_index_view_with_bank_transaction()
    {
        $bankTransactions = BankTransaction::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('portal.bank-transactions.index')); //make sure the route is correct

        // $ajax_response = $this->json('post', route('portal.bank-transactions.fetch'));
        // $ajax_response->assertStatus(200)
        //         ->assertJson([
        //             'code' => 200
        //         ]);

        $response
            ->assertOk()
            ->assertViewIs('portal.banking.transactions.index');
    }

    public function test_stores_the_bank_transaction_deposit_zero_beginning_balance()
    {
        $data = BankTransaction::factory()
            ->make([
                //'txntype' => $this->faker->randomElement(['withdrawal','deposit']),
                'txntype' => 'deposit',
                'date' => \Carbon\Carbon::now()
                ])
            ->toArray();

        $response = $this->post(route('portal.bank-transactions.store'), $data);

        $ba = BankTransaction::latest('id')->first();
        //assert that it gets the latest data first
        $this->assertDatabaseHas('bank_transactions',['code'=> $ba->code]);

    }

    public function test_stores_the_bank_transaction_withdraw_zero_beginning_balance()
    {
        $data = BankTransaction::factory()
            ->make([
                //'txntype' => $this->faker->randomElement(['withdrawal','deposit']),
                'txntype' => 'withdrawal',
                'date' => \Carbon\Carbon::now()
                ])
            ->toArray();

        $response = $this->post(route('portal.bank-transactions.store'), $data);

        //$response->assertRedirect()->assertSessionHasErrors('message');
        //assert that it gets the latest data first
        $response->assertSessionHas('danger', 'Cannot create withdraw entry when ending balance has 0.00.');

    }

    public function test_updates_the_bank_transaction()
    {
        $ba = BankTransaction::factory()->create();
        $data = BankTransaction::factory()
        ->make(['txntype' => $this->faker->randomElement(['withdrawal','deposit'])])
        ->toArray();

        $response = $this->put(route('portal.bank-transactions.update', vaultin($ba->code)), $data);

        $data['id'] = $ba->id;

        $this->assertDatabaseHas('bank_transactions', ['id'=>$data['id']]);

        //cannot assert url due to enequal vaultin or encryption code
        //$response->assertRedirect(route('portal.acknowledgement-receipts.show', vaultin($receipt->code)));
    }

    public function test_deletes_the_bank_transaction()
    {
        $ba = BankTransaction::factory()->create();

        $response = $this->delete(route('portal.bank-transactions.destroy', $ba));

        $response->assertRedirect(route('portal.bank-transactions.index'));

        $this->assertModelMissing($ba);
    }
}
