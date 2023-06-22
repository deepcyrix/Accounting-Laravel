<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class UserCreate extends Command
{
    protected $signature = 'user:create {type}
                            {--email= : The email for the user}
                            {--password= : The password for the user}';

    protected $description = 'Create a new user';

    public function handle()
    {
        $type = $this->argument('type');
        $password = $this->option('password');
        $email = $this->option('email');
        $role = $type == 'deepend'? 'Manager' : 'User';

        $userAttributes = [
            'active_organization_id' => 1,
            'first_name' => 'Namefor',
            'last_name' => $type == 'deepend'? 'Managerser' : 'Portalsser',
            'email' => $email,
            'avatar' => null,
            'uuid' => Str::uuid(),
            'bio' => 'Test '. $role,
            'password' => bcrypt($password ?: '2023ClientMgrYarn?#$'),
            'type' => $type == 'deepend'? $type : 'clientend',
        ];

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $org = Organization::find(1);
        $org->platforms()->attach(5);

        setPermissionsTeamId($org->id);
        $user = User::factory()->create($userAttributes);
        $user->organizations()->attach(1);
        $role = Role::whereName($role)->whereActiveOrganizationId(1)->first();
        $user->assignRole($role)->markEmailAsVerified();

        $this->info('User created successfully.');
    }
}
