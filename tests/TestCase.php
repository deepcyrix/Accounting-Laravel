<?php

namespace Tests;

use App\Models\Bank;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Organization;
use App\Models\Permission;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, WithFaker, DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling();
        // $this->artisan('migrate:fresh --seed');
        // $this->artisan('passport:install');
        // Create a Passport client for testing
        // $clientRepository = app(ClientRepository::class);
        // $client = $clientRepository->createPasswordClient(null, 'Your Testing Client', 'http://localhost');

        // Authenticate as the Passport client
        // Passport::actingAsClient($client);
        Notification::fake();
    }

    public function signInAPI($user = null)
    {
        $user = $user ?? User::factory()->create();
        Passport::actingAs($user);

        return $user;
    }

    public function signIn($user = null)
    {
        $user = $user ?? User::find(1);
        $this->actingAs($user);

        return $user;
    }

    public function signInClient($user = null)
    {
        $user = $user ?? User::find(2);
        $this->actingAs($user);

        return $user;
    }

    public function selectClient($organization = null)
    {
        $organization = $organization ?? Organization::all();

        return $organization;
    }

    public function createCategory()
    {
        $category = Category::create([
            'category' => 'Question',
            'uuid' => Str::uuid(),
            'color' => '#16a085',
        ]);

        return $category;
    }

    public function userRolePermit($entity)
    {
        $user = $this->signIn();
        Permission::create(['name' => 'create ' . $entity]);
        Permission::create(['name' => 'list ' . $entity]);
        Permission::create(['name' => 'view ' . $entity]);
        Permission::create(['name' => 'update ' . $entity]);
        Permission::create(['name' => 'delete ' . $entity]);
        $user->givePermissionTo(
            'create ' . $entity,
            'list ' . $entity,
            'view ' . $entity,
            'update ' . $entity,
            'delete ' . $entity
        );

        return $user;
    }

    public function userGivePermit($entity)
    {
        $user = $this->signIn();
        $user->givePermissionTo(
            'create ' . $entity,
            'list ' . $entity,
            'view ' . $entity,
            'update ' . $entity,
            'delete ' . $entity
        );

        return $user;
    }

    public function ProjectStore($project = null)
    {
        $user = $this->signIn();
        $organization = Organization::factory()->create();
        $attributes = [
            'client_id' => 1,
            'name' => $this->faker->firstName,
            'code' => $this->faker->word,
            'start' => $this->faker->date,
            'due' => $this->faker->date,
            'remarks' => $this->faker->word,
        ];
        $this->json('post', '/deep/clients/{uuid}/projects', $attributes);

        $project = Project::all();

        return $project;
    }

    public function BankStore($bank = null)
    {
        $user = $this->signIn();
        $organization = Organization::factory()->create();
        $attributes = [
            'client_id' => 1,
            'name'=> $this->faker->firstName,
            'currency_id' => 1,
            'account_name' => $this->faker->name,
            'account_number' => '098123123',
            'date_opened' => $this->faker->date,
            'account_type' => 'Savings',
            'purpose' => $this->faker->word,
            'branch' => $this->faker->word,
            'branch_manager' => $this->faker->name,
            'branch_address' => $this->faker->address,
            'branch_number' => '2',
        ];
        $this->json('post', '/deep/clients/{uuid}/banks', $attributes);

        $bank = Bank::all();

        return $bank;
    }

    public function CustomerStore($customer = null)
    {
        $user = $this->signIn();
        $organization = Organization::factory()->create();
        $attributes = [
            'code' => 'CS0000123',
            'client_id' => 1,
            'atc_id' => 1,
            'name' => $this->faker->firstName,
            'tin' => '111-111-111-111',
            'address' => $this->faker->address,
            'vat_type' => 'vat',
        ];
        $this->json('post', '/deep/clients/{uuid}/customers', $attributes);

        $customer = Customer::all();

        return $customer;
    }
}
