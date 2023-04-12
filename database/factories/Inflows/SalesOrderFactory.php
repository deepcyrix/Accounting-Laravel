<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
// use App\Models\Inflows\SalesOrderStatus;
use App\Models\StatusFlag;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SalesOrder>
 */
class SalesOrderFactory extends Factory
{
    protected $model = SalesOrder::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'date' => $this->faker->date,
            'amount' => $this->faker->randomNumber(5),
            //'inflow_status_id' => $this->faker->numberBetween(1, 4),
            'customer_id' => $this->faker->numberBetween(1, 5),
            'organization_id' => 1,
            'category' => $this->faker->randomElement(['sales', 'services']),
            'creator_id' => 1,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (SalesOrder $so) {
            
            $count = $this->faker->randomNumber(2);
            for($i = 1; $i <= $count; $i++){
                $qty = $this->faker->randomNumber(2);
                $unit_cost = $this->faker->randomNumber(5);
                $amount = $unit_cost * $qty;
                $so->salesOrderItems()->save(
                    SalesOrderItem::create([
                        'sales_order_id' => $so->id,
                        'item' => 'item',
                        'description' => 'description',
                        'qty' => $qty,
                        'unit_cost' => $unit_cost,
                        'amount' => $amount,
                    ])
                );
            }
            

            $status = $this->faker->randomElement(['draft', 'sent']);

            if ($status == 'draft') {
                $status = new StatusFlag([
                    'name' => 'Draft',
                    'remarks' => 'Sales Order draft created',
                ]);
                $so->statusFlags()->save($status);
                tracelog($so, 'drafted');
            } else {
                $status = new StatusFlag([
                    'name' => 'Sent to client',
                    'remarks' => 'Sales Order sent to client for review',
                ]);
                $so->statusFlags()->save($status);
                tracelog($so, 'sent to client for review');
            }
        });
    }
}
