<?php

namespace Database\Seeders;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BankFlowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $ba = BankAccount::create([
            'organization_id' => 1,
            'bank_id' => 9, //BPI
            'account_number' => '9832421223',
            'account_type_id' => 1, //Savings Account
            'currency_id' => 111, //PHP
            'label' => 'Bank Account Seeded',
            'routing_number' => '98242222',
            'creator_id' => 1,
        ]);

        $beginningEntry = BankBalance::create([
            'organization_id' => 1,
            'bank_account_id' => 9,
            'date' => '2023-06-01',
            'balance' => 350000,
            'status' => 'beginning',
            'remarks' => 'Beginning entry from seed',
        ]);

        $transaction = BankTransaction::create([
            'organization_id' => 1,
            'date' => '2023-06-01',
            'desc' => 'Desc from seed',
            'withdrawal' => 0,
            'deposit' => 5000,
            'vat_input' => 5000 * 0.12,
            'vat_output' => 0,
            'remarks' => 'remarks entry from seed',
            'balance' => $beginningEntry->balance + 5000,
            'reference' => 'RFID20123456789',
            'bank_account_id' => 9,
            'creator_id' => 1
        ]);

        $runningEntry = BankBalance::create([
            'organization_id' => 1,
            'bank_account_id' => 9,
            'date' => '2023-06-01',
            'balance' => 350000,
            'status' => 'running',
            'remarks' => 'running entry from seed',
        ]);

        $transaction2 = BankTransaction::create([
            'organization_id' => 1,
            'date' => '2023-06-01',
            'desc' => 'Desc from seed 2',
            'withdrawal' => 0,
            'deposit' => 10000,
            'vat_input' => 10000 * 0.12,
            'vat_output' => 1000,
            'remarks' => 'remarks entry 2 from seed',
            'balance' => $runningEntry->balance + 10000,
            'reference' => 'RFID20123456789',
            'bank_account_id' => 9,
            'creator_id' => 1
        ]);

        $confirmedEntry = BankBalance::create([
            'organization_id' => 1,
            'bank_account_id' => 9,
            'date' => '2023-06-01',
            'balance' => $transaction2->balance,
            'status' => 'confirmed',
            'remarks' => 'confirmed entry from seed',
        ]);
    }
}
