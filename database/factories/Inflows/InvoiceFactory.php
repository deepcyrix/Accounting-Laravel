<?php

namespace Database\Factories\Inflows;

use App\Models\StatusFlag;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\InvoiceStatus;
use App\Models\Inflows\ItemBreakdown;
use App\Models\Inflows\Downpayment;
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
            // 'wth' => $this->faker->randomNumber(2),
            'subtotal' => $this->faker->randomNumber(2),
            'total' => $this->faker->randomNumber(2),
            'ptd' => $this->faker->randomNumber(2),
            'public_notes' => $this->faker->text,
            'private_notes' => $this->faker->text,
            'organization_id' => 1,
            'customer_id' => $this->faker->numberBetween(1, 5),
            //'status' => $this->faker->randomElement(['draft', 'submitted', 'approved', 'sent', 'cancelled']),
            //'type' => $this->faker->randomElement(['ExVAT', 'IncVAT']),
            'project_id' => $this->faker->numberBetween(1, 2),
            'collection_status' => $this->faker->randomElement(['unpaid','paid','partial']),
            'category' => $this->faker->randomElement(['sales','service','progress-billing']),
            'subtotal_sales' => $this->faker->randomNumber(4)
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Invoice $inv) {
            $stats = $this->faker->randomElement(['draft','sent']);
            if($stats == 'draft'){
                $status = new StatusFlag([
                    'name' => 'Draft',
                    'remarks' => 'Invoice draft created',
                ]);
                $inv->statusFlags()->save($status);
            } else {
                $status = new StatusFlag([
                    'name' => 'Sent to client',
                    'remarks' => 'Invoice sent to client for review',
                ]);
                $inv->statusFlags()->save($status);
            }
            //$invStatus->save();


            $qty = 20;
            $unit_cost = $this->faker->randomNumber(5);
            $amount = $unit_cost * $qty;
            if($inv->category != 'progress-billing'){
                $invItem = InvoiceItem::create([
                    'invoice_id' => $inv->id,
                    'item' => 'item',
                    'description' => 'description',
                    'qty' => $qty,
                    'unit_cost' => $unit_cost,
                    'subtotal' => $amount,
                    'vat_type' => $this->faker->randomElement(['VATable','VAT Exempt','VAT Zero_Rated'])
                ]);

                // Downpayment::create([
                //     'invoice_id' => $inv->id,
                //     'description' => 'description',
                //     'amount' => 200,
                //     'amt_percentage' => 3
                // ]);

                $invItem->itemBreakdowns()->save(
                    ItemBreakdown::create([
                        'invoice_item_id' => $invItem->id,
                        'description' => 'Description',
                        'qty' => 12
                    ])
                );
            }
            if($inv->type == 'incVAT'){
                $invItem = InvoiceItem::create([
                    'invoice_id' => $inv->id,
                    'qty' => $qty,
                    'subtotal' => $amount,
                    'service_item_id'=>$this->faker->numberBetween(1, 5),
                    'invoice_period_id'=>$this->faker->numberBetween(1, 5),
                ]);
            }
            
        });
    }
}
