<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\Downpayment;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\ItemBreakdown;
use App\Models\StatusFlag;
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
        $randomDate = $this->faker->dateTimeBetween('2022-01-01', '2024-12-31')->format('Y-m-d');
        $dueDate = $this->faker->dateTimeInInterval($randomDate, $interval = '+5 days')->format('Y-m-d');

        return [
            'code' => $this->faker->unique->text(255),
            'inv_date' => $randomDate,
            'due_date' => $dueDate,
            'vatable' => $this->faker->randomNumber(3),
            'vatz' => $this->faker->randomNumber(2),
            'vatx' => $this->faker->randomNumber(2),
            // 'wth' => $this->faker->randomNumber(2),
            'subtotal' => $this->faker->randomNumber(2),
            'total' => 0,
            'ptd' => $this->faker->randomNumber(2),
            'public_notes' => $this->faker->text,
            'private_notes' => $this->faker->text,
            'organization_id' => 1,
            'customer_id' => $this->faker->numberBetween(1, 5),
            //'status' => $this->faker->randomElement(['draft', 'submitted', 'approved', 'sent', 'cancelled']),
            //'type' => $this->faker->randomElement(['ExVAT', 'IncVAT']),
            'project_id' => $this->faker->numberBetween(1, 2),
            'collection_status' => $this->faker->randomElement(['unpaid', 'paid', 'partial']),
            'category' => $this->faker->randomElement(['sales', 'service', 'progress-billing']),
            'subtotal_sales' => $this->faker->randomNumber(4),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Invoice $inv) {
            $stats = $this->faker->randomElement(['draft', 'sent']);
            if ($stats == 'draft') {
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

            $count = $this->faker->numberBetween(1, 10);
            for ($i = 1; $i <= $count; $i++) {
                $qty = $this->faker->numberBetween(10, 20);
                $unit_cost = mt_rand(1, 50) * $this->faker->randomElement([5, 10]);
                $amount = $unit_cost * $qty;
                $invItem = InvoiceItem::create([
                    'invoice_id' => $inv->id,
                    'item' => 'item',
                    'description' => 'description',
                    'qty' => $qty,
                    'unit_cost' => $unit_cost,
                    'subtotal' => $amount,
                    'vat_type' => $this->faker->randomElement(['VATable', 'VAT Exempt', 'VAT Zero_Rated']),
                ]);

                $inv->total += $amount;
                $inv->save();

                // $totalChildQty = 0;
                // $countx = $this->faker->randomNumber(1);
                // for ($i = 1; $i <= $countx; $i++) {
                //     $childQty = $this->faker->numberBetween(1, $qty - $totalChildQty);
                //     $totalChildQty += $childQty;
                //     $invItem->itemBreakdowns()->save(
                //         ItemBreakdown::create([
                //             'invoice_item_id' => $invItem->id,
                //             'description' => 'Breakdown',
                //             'qty' => $childQty,
                //         ])
                //     );
                // }
            }

            if ($inv->category == 'progress-billing') {
                $count = $this->faker->randomNumber(1);
                for ($i = 1; $i <= $count; $i++) {
                    Downpayment::create([
                        'invoice_id' => $inv->id,
                        'description' => 'description',
                        'amount' => $this->faker->randomNumber(2),
                        'amt_percentage' => $this->faker->randomNumber(1),
                    ]);
                }
            }
            // if ($inv->type == 'incVAT') {
            //     $invItem = InvoiceItem::create([
            //         'invoice_id' => $inv->id,
            //         'qty' => $qty,
            //         'subtotal' => $amount,
            //         'service_item_id'=>$this->faker->numberBetween(1, 5),
            //         'invoice_period_id'=>$this->faker->numberBetween(1, 5),
            //     ]);
            // }
        });
    }
}
