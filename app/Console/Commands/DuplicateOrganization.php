<?php

namespace App\Console\Commands;

use App\Models\Organization;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Inflows\SalesOrder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DuplicateOrganization extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:organization:duplicate {originalCode} {includeUsers}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Duplicate an organization with its related entities';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        DB::transaction(function () {
            $originalCode = $this->argument('originalCode');
            $includeRolesAndUsers = $this->argument('includeUsers');

            $orgName = $this->ask('Enter New Organization Name: ');
            $organization = Organization::whereCode($originalCode)->first();
            $newOrganization = $organization->replicate();
            $newOrganization->name = $orgName;
            $newOrganization->save();
            $newOrganization->platforms()->attach(5); //Maxima Platform
            $this->info("Organization {$organization->name} duplicated successfully.");

            if($includeRolesAndUsers == 1) {
                setPermissionsTeamId($newOrganization->id);

                $this->info("Creating {$organization->name} users.");
                $roles = Role::activeOrganizationWide($organization->id)
                    ->with('permissions')
                    ->get();
                foreach ($roles as $role) {
                    $newRole = $role->replicate();
                    $newRole->active_organization_id = $newOrganization->id;
                    $newRole->save();
                    $newRole->permissions()
                        ->sync($role->permissions()->pluck('id')->toArray());
                }

                $users = $organization->users;
                foreach($users as $user) {
                    $user->organizations()->attach($newOrganization->id);
                    $UserRoles = DB::table('model_has_roles')
                        ->where('active_organization_id', $organization->id)
                        ->get();
                    foreach ($UserRoles as $urole) {
                        $role = Role::find($urole->role_id);
                        $user->assignRole($role->name);
                    }
                }
            }

            $orders = SalesOrder::organizationWide($organization->id)
                ->with('salesOrderItems')->get();

            foreach ($orders as $order) {
                $newOrder = $order->replicate();
                $newOrder->organization_id = $newOrganization->id;
                $newOrder->save();

                foreach ($order->salesOrderItems as $item) {
                    $newItem = $item->replicate();
                    $newItem->sales_order_id = $newOrder->id;
                    $newItem->save();

                    foreach($item->breakdowns as $brk) {
                        $newBrk = $brk->replicate();
                        $newBrk->sales_order_item_id = $newItem->id;
                        $newBrk->save();
                    }
                }

                foreach($order->signatories as $signatory){
                    $newSig = $signatory->replicate();
                    $newSig->organization_id = $newOrganization->id;
                    $newSig->save();
                }

                foreach($order->statusFlags as $status) {
                    $newStatus = $status->replicate();
                    $newStatus->flaggable_id = $newOrder->id;
                    $newStatus->save();
                }
            }

            $this->info("Order Entries duplicated successfully.");
        });

        return 0;
    }
}
