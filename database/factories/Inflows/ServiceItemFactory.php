<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\ServiceItem;
use App\Models\Inflows\ServiceItemBreakdown;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceItem>
 */
class ServiceItemFactory extends Factory
{
    protected $model = ServiceItem::class;

    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->unique()->bothify('SI-####-????')),
            'organization_id' => auser()?->active_organization_id ?? 1,
            'project_id' => null,
            'name' => $this->faker->words(3, true),
            'category' => null,
            'amount' => $this->faker->randomFloat(2, 100, 5000),
            'unit' => 'Hour',
            'duration' => $this->faker->randomFloat(2, 1, 8),
            'kind' => $this->faker->randomElement(['exvat', 'incvat']),
            'vat_type' => $this->faker->randomElement(['VATable', 'VAT Exempt', 'VAT Zero_Rated', 'Non-VAT']),
            'availability' => 'Business Hours',
            'description' => $this->faker->sentence(),
            'created_by' => auser()?->id ?? 1,
            'modified_by' => null,
        ];
    }

    public function forOrganization(int $orgId): static
    {
        return $this->state(fn () => ['organization_id' => $orgId]);
    }

    public function withBreakdowns(int $count = 2): static
    {
        return $this->afterCreating(function (ServiceItem $item) use ($count) {
            for ($i = 0; $i < $count; $i++) {
                ServiceItemBreakdown::create([
                    'service_item_id' => $item->id,
                    'description' => $this->faker->words(2, true),
                    'qty' => (string) $this->faker->numberBetween(1, 5),
                ]);
            }
        });
    }
}
