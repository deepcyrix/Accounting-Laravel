<?php

namespace Tests;

use App\Models\Query;
use App\Models\User;
use App\Models\Bank;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Client;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use Str;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, WithFaker, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling();
        $this->artisan('passport:install');
    }

    public function signInAPI($user = null)
    {
        $user = $user ?? User::factory()->create();
        Passport::actingAs($user);
        return $user;
    }

    public function signIn($user = null)
    {
        //$user = $user ?? User::factory()->create(['type'=>'deepend']);
        $user = $user ?? User::find(1);
        $this->actingAs($user);
        return $user;
    }

    public function signInClient($user = null)
    {
        //$user = $user ?? User::factory()->create(['type'=>'deepend']);
        $user = $user ?? User::find(2);
        $this->actingAs($user);
        return $user;
    }

    public function selectClient($client = null)
    {
        $client= $client ?? Client::all();
        return $client;
    }
    public function createCategory()
    {
        $category = Category::create([
            'category' => 'Question',
            'uuid' => Str::uuid(),
            'color' => '#16a085'
        ]);
        return $category;
    }

    public function QueryStore($query = null){
        $user = $this->signIn();
        $category = $this->createCategory();
        $uuid = Str::uuid();
        $attributes = [
            'uuid' => $uuid->toString(),
            'query' => 'sample queries for test',
            'is_active' => '1',
            'description' => '{"ops":[{"insert":"sample description from portal\n"}]}',
            'author_id' => $user->id,
            'category' => $category->id
        ];
        $this->json('post','/deep/queries',$attributes);

        $query = Query::all();
        return $query;
    }

    public function userRolePermit($entity)
    {
        $user = $this->signIn();
        // $value = $action.'-'.$entity;
        Permission::create(['name' => 'create '.$entity]);
        Permission::create(['name' => 'list '.$entity]);
        Permission::create(['name' => 'view '.$entity]);
        Permission::create(['name' => 'update '.$entity]);
        Permission::create(['name' => 'delete '.$entity]);
        //$permission = Permission::create(['name'=> $value]);
        $user->givePermissionTo('create '.$entity,'list '.$entity,'view '.$entity,
        'update '.$entity,'delete '.$entity);

        return $user;
    }

    public function userGivePermit($entity)
    {
        $user = $this->signIn();
        $user->givePermissionTo('create '.$entity,'list '.$entity,'view '.$entity,
        'update '.$entity,'delete '.$entity);

        return $user;
    }

    public function EmployeeStore($employee = null){
        $user = $this->signIn();
        $client = Client::factory()->create();
        $attributes = [
            'code' => 'EM0000002',
            'first_name' => $this->faker->firstName,
            'last_name'  => $this->faker->lastName,
            'gender' => 'male',
            'civil_status' => 'Single',
            'client_id' => 1,
            'start_date' => $this->faker->date,
            'res_date' => $this->faker->date
        ];
        $this->json('post','/deep/clients/{uuid}/employees',$attributes);
       
        $employee= Employee::all();
        return $employee;
    }
    public function ProjectStore($project = null){
        $user = $this->signIn();
        $client = Client::factory()->create();
        $attributes = [
            'client_id' => 1,
            'name' => $this->faker->firstName,
            'code' => $this->faker->word,
            'start' => $this->faker->date,
            'due' => $this->faker->date,
            'remarks' => $this->faker->word,
            // 'created_at' => $this->faker->date,
            // 'updated_at' => $this->faker->date,
            // 'deleted_date' => $this->faker->date
        ];
        $this->json('post','/deep/clients/{uuid}/projects',$attributes);
        
        $project= Project::all();
        return $project;
    }
    public function BankStore($bank = null){
        $user = $this->signIn();
        $client = Client::factory()->create();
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
            'branch_number' => '2'
        ];
        $this->json('post','/deep/clients/{uuid}/banks',$attributes);
       
        $bank= Bank::all();
        return $bank;
    }
    public function CustomerStore($customer = null){
        $user = $this->signIn();
        $client = Client::factory()->create();
        $attributes = [
            'code' => 'CS0000123',
            'client_id' => 1,
            'atc_id' => 1,
            'name' => $this->faker->firstName,
            'tin' => '111-111-111-111',
            'address' => $this->faker->address,
            'vat_type' => 'vat',
        ];
        $this->json('post','/deep/clients/{uuid}/customers',$attributes);
       
        $customer = Customer::all();
        return $customer;
    }
}
