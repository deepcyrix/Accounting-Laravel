<?php

namespace Tests\Feature\Controllers\Core;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CustomerControllerTest extends TestCase
{
    use DatabaseTransactions, WithFaker;

    private $signedIn;
    protected function setUp(): void
    {
        parent::setUp();
        $this->signedIn = $this->signIn();
    }

    protected function getOrganization()
    {
        return $this->signedIn->organization;
    }

    public function test_access_index()
    {
        $response = $this->get('/core/customers');
        $response->assertStatus(200);
        $response->assertViewIs('core.customers.index');
        $response->assertViewHas('entries');
    }

    public function test_corporate_customer_store()
    {
        $randomNumber = $this->faker->numerify('##########');
        $randomNumber = $this->faker->randomElement(['+', '-']) . $randomNumber;
        $customerData = [
            'organization_id' => $this->getOrganization()->id,
            'company_name' => $this->faker->company,
            'first_name' => null,
            'middle_name' => null,
            'last_name' => null,
            'email' => $this->faker->email,
            'tin' => $this->faker->numerify('#########'),
            'contact_num' => $randomNumber,
            'isBackend' => 1
        ];

        $response = $this->post('/core/customers', $customerData);
        unset($customerData['isBackend']);
        $response->assertStatus(302);
        $this->assertDatabaseHas('customers', $customerData);
    }

    public function test_individual_customer_store()
    {
        $randomNumber = $this->faker->numerify('##########');
        $randomNumber = $this->faker->randomElement(['+', '-']) . $randomNumber;
        $customerData = [
            'organization_id' => $this->getOrganization()->id,
            'company_name' => null,
            'first_name' => $this->faker->firstName,
            'middle_name' => $this->faker->lastName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->email,
            'tin' => $this->faker->numerify('#########'),
            'contact_num' => $randomNumber,
            'isBackend' => 1
        ];

        $response = $this->post('/core/customers', $customerData);
        unset($customerData['isBackend']);
        $response->assertStatus(302);
        $this->assertDatabaseHas('customers', $customerData);
    }

    public function test_corporate_customer_update()
    {
        $randomNumber = $this->faker->numerify('##########');
        $randomNumber = $this->faker->randomElement(['+', '-']) . $randomNumber;
        $customerData = [
            'organization_id' => $this->getOrganization()->id,
            'company_name' => null,
            'first_name' => $this->faker->firstName,
            'middle_name' => $this->faker->lastName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->email,
            'tin' => $this->faker->numerify('#########'),
            'contact_num' => $randomNumber,
            'isBackend' => 1
        ];
        $response = $this->post('/core/customers', $customerData);

        $customer = \App\Models\Customer::first();
        $updatedData = [
            'company_name' => $this->faker->company,
            'first_name' => null,
            'middle_name' => null,
            'last_name' => null,
            'email' => $this->faker->email,
            'tin' => $this->faker->numerify('#########'),
            'contact_num' => $randomNumber,
            'isBackend' => 1
        ];

        $response = $this->put("/core/customers/{$customer->id}", $updatedData);

        unset($updatedData['isBackend']);
        $response->assertStatus(302);
        $this->assertDatabaseHas('customers', $updatedData);
    }


}
