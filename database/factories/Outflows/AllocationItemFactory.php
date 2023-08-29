<?php

namespace Database\Factories\Outflows;

use App\Models\Outflows\BudgetAllocation;
use App\Models\Project;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\AllocationItem>
 */
class AllocationItemFactory extends Factory
{
    public function definition()
    {
        return [
            'organization_id' => 1,
            'budget_allocation_id' => BudgetAllocation::all()->random()->first()->id,
            'code' => date('ymd') . str_pad(mt_rand(1000, 9999), 6, '0', STR_PAD_LEFT),
            'ref_no' => mt_rand(100000, 999999),
            'allocation_item' => $this->faker->sentence(),
            'approx_amt' => mt_rand(0, 50) * $this->faker->randomElement([5,10]),
        ];
    }
}
