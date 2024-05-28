<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderItem;
// use App\Models\Inflows\SalesOrderStatus;
use App\Models\Signatory;
use App\Models\StatusFlag;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Lottery;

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
            'date' => $this->faker->dateTimeBetween('-30 days'),
            'amount' => $this->faker->randomNumber(5),
            'customer_id' => $this->faker->numberBetween(1, 5),
            'organization_id' => 1,
            'category' => $this->faker->randomElement(['sales', 'service']),
            'creator_id' => 2,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (SalesOrder $order) {
            $count = $this->faker->randomNumber(2);
            for ($i = 1; $i <= $count; $i++) {
                SalesOrderItem::factory()->create(['sales_order_id' => $order->id]);
            }

            $status = $this->faker->randomElement(['draft', 'sent', 'uploaded', 'with invoice', 'fulfilled']);

            if ($status == 'draft') {
                $status = new StatusFlag([
                    'name' => 'Draft',
                    'remarks' => 'Sales Order draft created',
                ]);
                $order->statusFlags()->save($status);
                tracelog($order, 'drafted');
            } else if($status == 'sent') {
                $status = new StatusFlag([
                    'name' => 'Sent to client',
                    'remarks' => 'Sales Order sent to client for review',
                ]);
                $order->statusFlags()->save($status);
                tracelog($order, 'sent to client for review');
            } else if($status == 'uploaded') {
                $status = new StatusFlag([
                    'name' => 'Approved by client',
                    'remarks' => 'Sales Order has been marked approved by client',
                ]);
                $order->statusFlags()->save($status);
                tracelog($order, 'marked approved by client');
            } else if($status == 'with invoice') {
                $status = new StatusFlag([
                    'name' => "With {$order->category} invoice",
                    'remarks' => "Sales Order has been marked with invoice",
                ]);
                $order->statusFlags()->save($status);
                Invoice::factory()->create([
                    'sales_order_id' => $order->id,
                    'category' => $order->category,
                ]);
                tracelog($order, "marked with {$order->category} created");
            } else {
                $action = ($order->category == 'sales') ? 'fulfilled' : 'served';
                $status = new StatusFlag([
                    'name' => ucwords($action),
                    'remarks' => "Sales Order has been marked as {$action}",
                ]);
                $order->statusFlags()->save($status);
                Invoice::factory()->create([
                    'sales_order_id' => $order->id,
                    'category' => $order->category,
                ]);
                tracelog($order, "marked as {$action}");
            }

            if(($signatories = mt_rand(1, 10)) < 4) {
                for($i = 0; $i < $signatories; $i++) {
                    $order->signatories()->save(Signatory::factory()->make(['level' => $i + 1]));
                }
            }
        });
    }
}
