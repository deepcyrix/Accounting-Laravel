<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Justinkekeocha\DatabaseDump\Facades\DatabaseDump;
use Illuminate\Database\Seeder;

class DumpJsonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dump = DatabaseDump::getLatestDump();

        // $this->command->outputComponents()->info("Using dump: $dump->dumpFilePath");

        $dumpTables =  $dump->getDumpTables();
        foreach($dumpTables->dumpTables as $table){
            if ($table['name'] == 'migrations' || $table['name'] == 'model_has_roles' || $table['name'] == 'role_has_permissions') {
                continue; // Skip this iteration and move to the next one
            }
            DatabaseDump::getLatestDump()->getDumpTables()->getTableData($table['name'])->seed();
        }
        // DatabaseDump::getLatestDump()->getDumpTables()->getTableData('sales_orders')->seed();
        // DatabaseDump::getLatestDump()->getDumpTables()->getTableData('customers')->seed();

        $this->command->info('done seeding..');
    }
}
