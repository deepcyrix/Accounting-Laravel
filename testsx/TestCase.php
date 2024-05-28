<?php

namespace Tests;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Laravel\Passport\Passport;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, WithFaker, DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling();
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
}
