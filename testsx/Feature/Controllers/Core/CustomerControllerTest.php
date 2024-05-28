<?php

uses(\Illuminate\Foundation\Testing\DatabaseTransactions::class);
uses(\Illuminate\Foundation\Testing\WithFaker::class);

beforeEach(function () {
    $this->signedIn = $this->signIn();
});

function getOrganization()
{
    return $this->signedIn->organization;
}

test('access index', function () {
    $response = $this->get('/core/customers');
    $response->assertStatus(200);
    $response->assertViewIs('core.customers.index');
    $response->assertViewHas('entries');
});

test('corporate customer store', function () {
    $randomNumber = $this->faker->numerify('##########');
    $randomNumber = $this->faker->randomElement(['+', '-']) . $randomNumber;
    $customerData = [
        'organization_id' => getOrganization()->id,
        'company_name' => $this->faker->company,
        'first_name' => null,
        'middle_name' => null,
        'last_name' => null,
        'email' => $this->faker->email,
        'tin' => $this->faker->numerify('#########'),
        'contact_num' => $randomNumber,
    ];

    $response = $this->post('/core/customers', $customerData);
    $response->assertStatus(302);
    $this->assertDatabaseHas('customers', $customerData);
});

test('individual customer store', function () {
    $randomNumber = $this->faker->numerify('##########');
    $randomNumber = $this->faker->randomElement(['+', '-']) . $randomNumber;
    $customerData = [
        'organization_id' => getOrganization()->id,
        'company_name' => null,
        'first_name' => $this->faker->firstName,
        'middle_name' => $this->faker->lastName,
        'last_name' => $this->faker->lastName,
        'email' => $this->faker->email,
        'tin' => $this->faker->numerify('#########'),
        'contact_num' => $randomNumber,
    ];

    $response = $this->post('/core/customers', $customerData);
    $response->assertStatus(302);
    $this->assertDatabaseHas('customers', $customerData);
});

test('corporate customer update', function () {
    $randomNumber = $this->faker->numerify('##########');
    $randomNumber = $this->faker->randomElement(['+', '-']) . $randomNumber;
    $customerData = [
        'organization_id' => getOrganization()->id,
        'company_name' => null,
        'first_name' => $this->faker->firstName,
        'middle_name' => $this->faker->lastName,
        'last_name' => $this->faker->lastName,
        'email' => $this->faker->email,
        'tin' => $this->faker->numerify('#########'),
        'contact_num' => $randomNumber,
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
    ];

    $response = $this->put("/core/customers/{$customer->id}", $updatedData);

    $response->assertStatus(302);
    $this->assertDatabaseHas('customers', $updatedData);
});