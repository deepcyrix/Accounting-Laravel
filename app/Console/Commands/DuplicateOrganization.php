<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Models\Customer;
use App\Models\Inflows\SalesOrder;
use App\Models\Organization;
use App\Models\Role;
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
        DB::beginTransaction();
        
        try {
            $originalCode = $this->argument('originalCode');
            $includeRolesAndUsers = $this->argument('includeUsers');

            $orgName = $this->ask('Enter New Organization Name: ');
            $organization = Organization::whereCode($originalCode)->first();
            $newOrganization = $organization->replicate();
            $newOrganization->name = $orgName;
            $newOrganization->save();
            $newOrganization->platforms()->attach(5); //Maxima Platform
            $this->info("Organization {$organization->name} duplicated successfully.");

            if ($includeRolesAndUsers == 1) {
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
                foreach ($users as $user) {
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
                $customer = $order->customer;
                $newCustomer = $customer?->replicate();
                $newProject = $order->project?->replicate();

                $cust = Customer::find($order->customer_id);
                $repCust = $cust->replicate();

                $this->info('Customer: '.$newCustomer->id);
                $this->info('Old Customer: '.$order->customer->name);
                $this->info('Ref Customer: '.$cust->id);
                $this->info('Rep Customer: '.$repCust->id);

                $newOrder = $order->replicate();
                $newOrder->organization_id = $newOrganization->id;
                $newOrder->customer_id = $newCustomer?->id ?? 0;
                $newOrder->project_id = $newProject?->id ?? 0;
                $newOrder->save();

                foreach ($order->salesOrderItems as $item) {
                    $newItem = $item->replicate();
                    $newItem->sales_order_id = $newOrder->id;
                    $newItem->save();

                    foreach ($item->breakdowns as $brk) {
                        $newBrk = $brk->replicate();
                        $newBrk->sales_order_item_id = $newItem->id;
                        $newBrk->save();
                    }
                }

                // if($order->invoice) {
                //     $newInvoice = $order->invoice->replicate();
                // }

                $activities = Activity::where('subject_type', SalesOrder::class)
                    ->where('subject_id', $order->id)
                    ->get();

                foreach ($activities as $activity) {
                    $properties = json_decode($activity->properties, true);
                    $properties['organization_id'] = $newOrganization->id;
                    $activity->properties = json_encode($properties);
                    $activity->save();
                }

                foreach ($order->signatories as $signatory) {
                    $newSig = $signatory->replicate();
                    $newSig->organization_id = $newOrganization->id;
                    $newSig->signatoryable_id = $newOrder->id;
                    $newSig->save();
                }

                foreach ($order->statusFlags as $status) {
                    $newStatus = $status->replicate();
                    $newStatus->flaggable_id = $newOrder->id;
                    $newStatus->save();
                }
            }

            $this->info('Order Entries duplicated successfully.');

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $this->error('Something went wrong: '.$e);

            $this->error('Process failed. Please contact the system administrator.');
        }
    }
}
