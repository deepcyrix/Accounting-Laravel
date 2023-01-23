<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\Invoice;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Invoice::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'code' => $this->faker->unique->text(255),
            'inv_date' => $this->faker->date,
            'due_date' => $this->faker->date,
            'vatable' => $this->faker->randomNumber(3),
            'vatz' => $this->faker->randomNumber(2),
            'vatx' => $this->faker->randomNumber(2),
            'wth' => $this->faker->randomNumber(2),
            'subtotal' => $this->faker->randomNumber(2),
            'total' => $this->faker->randomNumber(2),
            'ptd' => $this->faker->randomNumber(2),
            'public_notes' => $this->faker->text,
            'private_notes' => $this->faker->text,
            'organization_id' => 1,
            'customer_id' => $this->faker->numberBetween(1,5),
            'status' => $this->faker->randomElement(['draft', 'submitted', 'approved', 'sent', 'cancelled']),
            'type' => $this->faker->randomElement(['exVAT', 'incVAT']),
            'project_id' => $this->faker->numberBetween(1,5),
        ];
    }
}
