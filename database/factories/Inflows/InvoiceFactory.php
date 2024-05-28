<?php

namespace Database\Factories\Inflows;

use App\Models\Inflows\CollectionHistory;
use App\Models\Inflows\Downpayment;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\ItemBreakdown;
use App\Models\Signatory;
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
        $randomDate = $this->faker->dateTimeBetween('-30 days')->format('Y-m-d');
        $dueDate = $this->faker->dateTimeInInterval($randomDate, interval: '+5 days')->format('Y-m-d');

        return [
            // 'code' => $this->faker->unique->text(255),
            'inv_date' => $randomDate,
            'due_date' => $dueDate,
            'vatable' => $this->faker->randomNumber(3),
            'vatz' => $this->faker->randomNumber(2),
            'vatx' => $this->faker->randomNumber(2),
            // 'wth' => $this->faker->randomNumber(2),
            'subtotal' => $this->faker->randomNumber(2),
            'total' => 0,
            'ptd' => $this->faker->randomNumber(2),
            'public_notes' => $this->faker->realText(),
            'private_notes' => $this->faker->realText(),
            'organization_id' => 1,
            'customer_id' => $this->faker->numberBetween(1, 5),
            //'status' => $this->faker->randomElement(['draft', 'submitted', 'approved', 'sent', 'cancelled']),
            //'type' => $this->faker->randomElement(['ExVAT', 'IncVAT']),
            'project_id' => $this->faker->numberBetween(1, 2),
            'collection_status' => $this->faker->randomElement(['unpaid']),
            'category' => $this->faker->randomElement(['sales', 'service']),
            'subtotal_sales' => $this->faker->randomNumber(4),
            'creator_id' => 2
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Invoice $inv) {
            $count = $this->faker->numberBetween(1, 10);
            for ($i = 1; $i <= $count; $i++) {
                [$word, $definition] = $this->faker->dictionary();
                $qty = $this->faker->numberBetween(10, 20);
                $unit_cost = mt_rand(1, 50) * $this->faker->randomElement([5, 10]);
                $amount = $unit_cost * $qty;
                $invItem = InvoiceItem::create([
                    'invoice_id' => $inv->id,
                    'item' => $word,
                    'description' => $definition,
                    'qty' => $qty,
                    'unit_cost' => $unit_cost,
                    'subtotal' => $amount,
                    'vat_type' => $this->faker->randomElement(['VATable', 'VAT Exempt', 'VAT Zero_Rated']),
                ]);

                $inv->total += $amount;
            }
            $inv->save();

            $stats = $this->faker->randomElement(['draft', 'sent', 'partial', 'fully']);

            if($inv->sales_order_id !== null) {
                $currentStatus = $inv->salesOrder->currentStatus()->name;
                if($currentStatus === 'Fulfilled' || $currentStatus === 'Served') {
                    $stats = 'fully';
                } else {
                    $stats = $this->faker->randomElement(['partial', 'fully']);
                }
            }

            if ($stats == 'draft') {
                $status = new StatusFlag([
                    'name' => 'Draft',
                    'remarks' => 'Invoice draft created',
                ]);
                $inv->statusFlags()->save($status);
                $inv->collection_status = 'unpaid';
                tracelog($inv, 'draft');
            } else if($stats == 'sent') {
                $status = new StatusFlag([
                    'name' => 'Sent to client',
                    'remarks' => 'Invoice sent to client for review',
                ]);
                $inv->statusFlags()->save($status);
                $inv->collection_status = 'unpaid';
                tracelog($inv, 'sent to client for review');
            } else if ($stats == 'partial') {
                $status = new StatusFlag([
                    'name' => 'Partially collected',
                    'remarks' => 'Invoice was set to partially collected with reference ID',
                ]);
                $inv->statusFlags()->save($status);
                $inv->collection_status = 'partial';
                tracelog($inv, 'set to partially collected');
                $total = $inv->total - mt_rand(1, $inv->total - 1);
                $collection = CollectionHistory::factory()->create([
                    'customer_id' => $inv->customer_id ?? null,
                    'amount' => $total,
                ]);

                $inv->histories()->attach($collection->id, ['amount' => $total]);
            } else {
                $status = new StatusFlag([
                    'name' => 'Fully collected',
                    'remarks' => 'Invoice was set to fully collected with reference ID',
                ]);
                $inv->statusFlags()->save($status);
                $inv->collection_status = 'paid';
                tracelog($inv, 'set to full collected');
                $collection = CollectionHistory::factory()->create([
                    'customer_id' => $inv->customer_id ?? null,
                    'amount' => $inv->total,
                ]);

                $inv->histories()->attach($collection->id, ['amount' => $inv->total]);
            }
            $inv->save();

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

            if(($signatories = mt_rand(1, 10)) < 4) {
                for($i = 0; $i < $signatories; $i++) {
                    $inv->signatories()->save(Signatory::factory()->make(['level' => $i + 1]));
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
