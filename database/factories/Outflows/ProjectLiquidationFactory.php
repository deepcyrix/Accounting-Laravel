<?php

namespace Database\Factories\Outflows;

use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\ProjectLiquidation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\ProjectLiquidation>
 */
class ProjectLiquidationFactory extends Factory
{
    protected $model = ProjectLiquidation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        [$word, $definition] = $this->faker->dictionary();

        return [
            'organization_id' => 1,
            // 'project_cash_advance_id' => ProjectCashAdvance::select('id','organization_id')->where('organization_id',1)->get()->random()->first()->id,
            'budget_item' => $word,
            'budget_amt' => mt_rand(0, 50) * $this->faker->randomElement([5, 10]),
            'purpose' => $definition,
        ];
    }
}
