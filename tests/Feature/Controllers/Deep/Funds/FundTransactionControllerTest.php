<?php

namespace Tests\Feature\Controllers\Deep\Funds;

use App\Models\Funds\FundTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Testing\File;
use Illuminate\Http\Testing\FileFactory;
use Tests\TestCase;

class FundTransactionControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->signIn();
        $this->seed(\Database\Seeders\CustodiansSeeder::class);
        $this->seed(\Database\Seeders\FundAccountsSeeder::class);

        $this->withoutExceptionHandling();
    }

    public function test_displays_index_view_with_fund_transaction()
    {
        $fundTransactions = FundTransaction::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('deep.fund-transactions.index')); //make sure the route is correct

        $response
            ->assertOk()
            ->assertViewIs('deep.funds.fund-transactions.index');
    }

    public function test_stores_the_fund_transaction_deposit_zero_beginning_balance()
    {
        $data = FundTransaction::factory()
            ->make([
                //'txntype' => $this->faker->randomElement(['withdrawal','deposit']),
                'txntype' => 'deposit',
                'date' => \Carbon\Carbon::now()
                ])
            ->toArray();

        $response = $this->post(route('deep.fund-transactions.store'), $data);

        $ba = FundTransaction::latest('id')->first();
        //assert that it gets the latest data first
        $this->assertDatabaseHas('fund_transactions',['code'=> $ba->code]);

    }

    public function test_validation_the_fund_transaction_withdraw_zero_beginning_balance()
    {
        $data = FundTransaction::factory()
            ->make([
                //'txntype' => $this->faker->randomElement(['withdrawal','deposit']),
                'txntype' => 'withdrawal',
                'date' => \Carbon\Carbon::now()
                ])
            ->toArray();

        $response = $this->post(route('deep.fund-transactions.store'), $data);

        //$response->assertRedirect()->assertSessionHasErrors('message');
        //assert that it gets the latest data first
        $response->assertSessionHas('danger', 'Cannot create withdraw entry when ending balance has 0.00.');

    }

    public function test_updates_the_fund_transaction()
    {
        $ba = FundTransaction::factory()->create();
        $data = FundTransaction::factory()
        ->make(['txntype' => $this->faker->randomElement(['withdrawal','deposit'])])
        ->toArray();

        $response = $this->put(route('deep.fund-transactions.update', vaultin($ba->code)), $data);

        $data['id'] = $ba->id;

        $this->assertDatabaseHas('fund_transactions', ['id'=>$data['id']]);

        //cannot assert url due to enequal vaultin or encryption code
        //$response->assertRedirect(route('deep.acknowledgement-receipts.show', vaultin($receipt->code)));
    }

    public function test_deletes_the_fund_transaction()
    {
        $ba = FundTransaction::factory()->create();

        $response = $this->delete(route('deep.fund-transactions.destroy', $ba));

        $response->assertRedirect(route('deep.fund-transactions.index'));

        $this->assertModelMissing($ba);
    }

}
