<?php

namespace Database\Factories\Banking;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Lottery;

class BankTransactionFactory extends Factory
{
    protected $model = BankTransaction::class;

    public function definition()
    {
        $data = [
            'code' => $this->faker->unique->text(255),
            'date' => $this->faker->dateTimeInInterval('-3 months', '+1 day'),
            'desc' => $this->faker->words(mt_rand(2,5), true),
            'vat_input' => $this->faker->randomNumber(4),
            'vat_output' => $this->faker->randomNumber(4),
            'remarks' => $this->faker->words(mt_rand(2,5), true),
            'balance' => 0,
            'organization_id' => 1,
            'bank_account_id' => $this->faker->numberBetween(1, 10),
            'creator_id' => 1,
        ];

        if((bool) mt_rand(0,1)) {
            $data['deposit'] = $this->faker->randomNumber(4);
        } else {
            $data['withdrawal'] = $this->faker->randomNumber(4);
        }

        return $data;
    }

    public function configure()
    {
        return $this->afterCreating(function (BankTransaction $bankTransaction) {
            // Add beginning balance to the bank account if does not have beginning balance
            // Get the latest balance to the bankaccount
            // Subtract if withdrawal, add if deposit
            // Ensure when withdrawing it does not reach negative balance

            $balance = $this->createBalance($bankTransaction->bankAccount, $bankTransaction);

            $this->updateTransactionBalance($balance, $bankTransaction);

            Lottery::odds(1, 10)
                ->winner(function () use ($bankTransaction) {
                    for ($i = 0; $i < mt_rand(3, 5); $i++) {
                        // Create multiple transactions on same date
                        $data = $this->definition();
                        $data['date'] = $bankTransaction->date->toDateString();

                        $bankTransaction = BankTransaction::create($data);
                        $balance = $this->createBalance($bankTransaction->bankAccount, $bankTransaction);
                        $this->updateTransactionBalance($balance, $bankTransaction);
                    }
                })->choose(1);
        });
    }

    private function createBalance(BankAccount $bankAccount, BankTransaction $bankTransaction)
    {
        if(! $bankAccount->hasBeginningEntry()) {
            $bankBalance = BankBalance::create([
                'organization_id' => 1,
                'bank_account_id' => $bankAccount->id,
                'date' => $bankTransaction->date->toDateString(),
                'balance' => mt_rand(100000, 999999),
                'status' => 'beginning',
                'remarks' => 'Beginning Balance',
            ]);
        }

        /** @var \App\Models\Banking\BankBalance|null $balance */
        $balance = $bankAccount->getLatestEntryAttribute();
        if($bankTransaction->isDeposit()) {
            $bankBalance = BankBalance::create([
                'organization_id' => 1,
                'bank_account_id' => $bankAccount->id,
                'date' => $bankTransaction->date->toDateString(),
                'balance' => $balance->balance + (int) $bankTransaction->deposit,
                'status' => 'confirmed',
                'remarks' => 'Confirmed balance',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        if($bankTransaction->isWithdrawal()) {
            $bankBalance = BankBalance::create([
                'organization_id' => 1,
                'bank_account_id' => $bankAccount->id,
                'date' => $bankTransaction->date->toDateString(),
                'balance' => $balance->balance - (int) $bankTransaction->withdrawal,
                'status' => 'confirmed',
                'remarks' => 'Confirmed balance',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        return $bankBalance;

    }

    private function updateTransactionBalance(BankBalance $bankBalance, BankTransaction $bankTransaction)
    {
        $bankTransaction->update([
            'balance' => $bankBalance->balance
        ]);
    }
}
