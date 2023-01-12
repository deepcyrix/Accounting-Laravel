<?php

namespace Database\Seeders;

use App\Models\Banking\AccountType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AccountType::create(['name'=>'Savings Account']);
        AccountType::create(['name'=>'Checking Account']);
        AccountType::create(['name'=>'Time Deposit Account']);
        AccountType::create(['name'=>'Foreign Currency Account']);
        AccountType::create(['name'=>'Joint Account']);
    }
}