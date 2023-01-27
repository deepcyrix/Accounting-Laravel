<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Verb;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SolarFlowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $verbs = Verb::select('id')->get();
        //inflows
        Module::create(['name' => 'Sales Order'])->verbs()->attach($verbs);
        Module::create(['name' => 'Invoice'])->verbs()->attach($verbs);
        Module::create(['name' => 'Acknowledgment Receipt'])->verbs()->attach($verbs);
        Module::create(['name' => 'Invoice'])->verbs()->attach($verbs);
        //outflows
        Module::create(['name' => 'Payment Request'])->verbs()->attach($verbs);
        Module::create(['name' => 'Cash Advance'])->verbs()->attach($verbs);
        Module::create(['name' => 'Project Cash Advance'])->verbs()->attach($verbs);
        Module::create(['name' => 'Cash Voucher'])->verbs()->attach($verbs);
        Module::create(['name' => 'Check Voucher'])->verbs()->attach($verbs);
        Module::create(['name' => 'Petty Cash Voucher'])->verbs()->attach($verbs);
        //banking
        Module::create(['name' => 'Bank Account'])->verbs()->attach($verbs);
        Module::create(['name' => 'Bank Transaction'])->verbs()->attach($verbs);

        
    }
}
