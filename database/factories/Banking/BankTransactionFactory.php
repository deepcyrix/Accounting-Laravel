<?php

namespace Database\Factories\Banking;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Lottery;

class BankTransactionFactory extends Factory
{
    protected $model = BankTransaction::class;

    public function organization($organization): Factory
    {
        return $this->state(function (array $attributes) use($organization) {
            return [
                'organization_id' => $organization,
            ];
        })->afterCreating(function (BankTransaction $bt) use ($organization) {
            $bt->update(['organization_id' => $organization]);
        });
    }

    public function definition()
    {
        $randomDate = $this->faker->dateTimeBetween('-3 months')->format('Y-m-d');
        $data = [
            'code' => $this->faker->unique->text(255),
            'date' => $randomDate,
            'desc' => $this->faker->words(mt_rand(2, 5), true),
            'vat_input' => $this->faker->numberDivisibleBy100(max: 1000),
            'vat_output' => $this->faker->numberDivisibleBy100(max: 1000),
            'remarks' => $this->faker->words(mt_rand(2, 5), true),
            'balance' => 0,
            'organization_id' => 1,
            'bank_account_id' => $this->faker->numberBetween(1, 10),
            'creator_id' => 1,
        ];

        if ((bool) mt_rand(0, 1)) {
            $data['deposit'] = $this->faker->numberDivisibleBy100();
        } else {
            $data['withdrawal'] = $this->faker->numberDivisibleBy100();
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
        });
    }

    private function createBalance(BankAccount $bankAccount, BankTransaction $bankTransaction)
    {
        // if (!$bankAccount->hasBeginningEntry()) {
        //     $bankBalance = BankBalance::factory()->create([
        //         'organization_id' => $bankAccount->organization->id,
        //         'bank_account_id' => $bankAccount->id,
        //         'balance' => $this->faker->numberDivisibleBy1000(),
        //         'status' => 'beginning',
        //         'remarks' => 'Beginning Balance',
        //     ]);
        // }

        if ($bankTransaction->isDeposit()) {
            $bankBalance = BankBalance::create([
                'organization_id' => $bankAccount->organization->id,
                'bank_account_id' => $bankAccount->id,
                'date' => $bankTransaction->date->toDateString(),
                'balance' => (int) $bankTransaction->balance,
                'status' => 'confirmed',
                'remarks' => 'Confirmed balance',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        if ($bankTransaction->isWithdrawal()) {
            $bankBalance = BankBalance::create([
                'organization_id' => $bankAccount->organization->id,
                'bank_account_id' => $bankAccount->id,
                'date' => $bankTransaction->date->toDateString(),
                'balance' => (int) $bankTransaction->balance,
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
            'balance' => $bankBalance->balance,
        ]);
    }
}
