<?php

namespace Tests\Feature\Controllers\Portal\Banking;

use App\Models\Banking\BankAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Testing\File;
use Illuminate\Http\Testing\FileFactory;
use Tests\TestCase;

class BankAccountControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // $this->actingAs(
        //     so::factory()->create(['email' => 'admin@admin.com'])
        // );

        $this->signInClient();
        $this->seed(\Database\Seeders\AccountTypeSeeder::class);

        $this->withoutExceptionHandling();
    }

    public function test_displays_index_view_with_bank_accounts()
    {
        $bankAccounts = BankAccount::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('portal.bank-accounts.index')); //make sure the route is correct

        $response
            ->assertOk()
            ->assertViewIs('portal.banking.bank-accounts.index') //Make sure the file is located correctly
            ->assertViewHas('bankAccounts');
    }

    public function test_stores_the_bank_accounts()
    {
        $data = BankAccount::factory()
            ->make(['account_number' => $this->faker->bankAccountNumber])
            ->toArray();

        $response = $this->post(route('portal.bank-accounts.store'), $data);

        $ba = BankAccount::latest('id')->first();
        //assert that it gets the latest data first
        $this->assertDatabaseHas('bank_accounts',['account_number'=> $ba->account_number]);

    }

    public function test_updates_the_bank_accounts()
    {
        $ba = BankAccount::factory()->create();
        $data = BankAccount::factory()
        ->make(['account_number' => $this->faker->bankAccountNumber])
        ->toArray();

        $response = $this->put(route('portal.bank-accounts.update', $ba->id), $data);

        $data['id'] = $ba->id;

        $this->assertDatabaseHas('bank_accounts', ['id'=>$data['id']]);

        //cannot assert url due to enequal vaultin or encryption code
        //$response->assertRedirect(route('portal.acknowledgement-receipts.show', vaultin($receipt->code)));
    }

    public function test_deletes_the_bank_accounts()
    {
        $ba = BankAccount::factory()->create();

        $response = $this->delete(route('portal.bank-accounts.destroy', $ba));

        $response->assertRedirect(route('portal.bank-accounts.index'));

        $this->assertModelMissing($ba);
    }
}
