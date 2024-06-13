<?php

namespace Database\Factories\Inflows;

use App\Http\Controllers\Inflows\OtherInflowController;
use App\Http\Requests\OtherInflowStoreRequest;
use App\Models\Customer;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowItem;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inflows\OtherInflow>
 */
class OtherInflowFactory extends Factory
{

    protected $model = OtherInflow::class;
    /**
    * Indicate to set an organization.
    */
    public function organization($organization): Factory
    {
        return $this->state(function (array $attributes) use($organization) {
            $customers = Customer::where('organization_id' , $organization)
                ->with('projects')
                ->get();
            if ($customers->count() >= 10) { //upto 10 existing customer
                $customer = $customers->random();
            } else {
                $customer = Customer::factory()->create(['organization_id' => $organization]);
            }

            $projects = $customer->projects;
            if ($projects->count() >= 3) { // upto 10 existing project
                $project = $projects->random();
            }
            else {
                $project = Project::factory()->for($customer)->create(['organization_id' => $organization]);
            }
            
            return [
                'organization_id' => $organization,
                'customer_id' => $customer->id,
                'project_id' => $project->id,
            ];
        })->afterCreating(function (OtherInflow $other) use ($organization) {
            $other->customer->update(['organization_id' => $organization]);
            $other->project->update(['organization_id' => $organization]);
        });
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $frequency = $this->faker->randomElement(['onetime', 'daily', 'weekly', 'monthly', 'quarterly', 'yearly']);
        $randomDate = $this->faker->dateTimeBetween('2022-01-01', '2024-12-31')->format('Y-m-d H:i:s');
        if ($frequency == 'onetime') {
            $startDate = null;
            $endDate = null;
        } else {
            $startDate = $this->faker->dateTimeBetween(Carbon::parse($randomDate)->subMonth()->format('Y-m-d H:i:s'), $randomDate);
            $endDate = $this->faker->dateTimeBetween($startDate->format('Y-m-d H:i:s'). '. +1 day', $startDate->format('Y-m-d H:i:s').' +1 month');
        }

        return [
            'description' => $this->faker->realText(),
            'expected_date' => $randomDate,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_expected_amt' => $this->faker->randomNumber(3),
            //'actual_amt' => $this->faker->randomNumber(3),
            'frequency' => $frequency,
            'status' => $this->faker->randomElement(['received', 'active', 'draft']),
            'received_date' => $this->faker->dateTimeBetween('2022-01-01', '2024-12-31')->format('Y-m-d'),
            'notes' => $this->faker->text(10),
            'project_id' => $this->faker->numberBetween(1, 2),
            'customer_id' => $this->faker->numberBetween(1, 2),
            'creator_id' => 1,
            'organization_id' => 1,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (OtherInflow $otherInflow) {
            $brkLines = $this->generateRandomBrkLine();
            $request = new OtherInflowStoreRequest();
            $startDate = Carbon::parse($otherInflow->start_date)->format('Y-m-d');
            $endDate = Carbon::parse($otherInflow->end_date)->format('Y-m-d');
            $request->replace([
                'project_id' => $otherInflow->project_id,
                'customer_id' => $otherInflow->customer_id,
                'status' => $otherInflow->status,
                'brk_lines' => json_encode($brkLines),
                'total_amt_breakdown_inp' => collect($brkLines)->sum('expected_amt'),
                'frequency' => $otherInflow->frequency,
                'range_date' => "{$startDate} - {$endDate}",
                'received_date' => $otherInflow->received_date,
                'notes' => $this->faker->realText(),
                'organization_id' => $otherInflow->organization_id,
                'description' => $otherInflow->description,
                'expected_date' => $otherInflow->expected_date
            ]);

            $otherInflow->forceDelete();

            $this->generateMultiple($request);
        });
    }

    public function generateRandomBrkLine()
    {
        $brkLines = [];
        foreach(range(0, mt_rand(1, 15)) as $count) {
            $brkLines[$count]['inflow_item'] = $this->faker->dictionaryWord();
            $brkLines[$count]['expected_amt'] = mt_rand(1, 1000);
        }

        return $brkLines;
    }

    public function generateMultiple(OtherInflowStoreRequest $request)
    {
        // Check if expected_date is within range_date if provided
        $startDate = null;
        $endDate = null;
        if (!empty($request->range_date)) {
            $rangeParts = getRangePeriod($request->range_date);
            $startDate = Carbon::parse($rangeParts[0]);
            $endDate = Carbon::parse($rangeParts[1]);

            $expectedDate = $startDate;
            if (!empty($request->expected_date)) {
                $expectedDate = Carbon::parse($request->expected_date);
            }
        }

        switch($request->frequency) {
            case 'onetime':
                $this->storeInflows($request, $request->expected_date);
                break;
            case 'daily':
                $interval = $startDate->diffInDays($endDate);
                $entriesCount = $interval + 1;

                for ($i = 0; $i < $entriesCount; $i++) {
                    $currentDate = $startDate->copy()->addDays($i);
                    $this->storeInflows($request, $currentDate, $startDate, $endDate);
                }
                break;
            case 'weekly':
                $currentDate = $startDate->copy();
                $selectedWeekday = $request->weekday;

                while ($currentDate->lte($endDate)) {
                    if ($currentDate->format('N') == $selectedWeekday) {
                        $this->storeInflows($request, $currentDate, $startDate, $endDate);
                    }
                    $currentDate->addDay();
                }
                break;
            case 'monthly':
                $currentDate = Carbon::parse($request->expected_date)->copy();
                $selectedDay = $currentDate->day;

                while ($currentDate->lte($endDate)) {
                    if ($currentDate->day === $selectedDay) {
                        $this->storeInflows($request, $currentDate, $startDate, $endDate);
                    }
                    $currentDate->addMonth();
                }
                break;
            case 'quarterly':
                $expectedDate = Carbon::parse($request->expected_date);
                $recurrences = getQuarterlyRecurrences($startDate, $endDate, $expectedDate);
                foreach ($recurrences as $recurrence) {
                    $this->storeInflows($request, $recurrence, $startDate, $endDate);
                }
                break;
            case 'yearly':
                $startYear = Carbon::parse($startDate)->year;
                $endYear = Carbon::parse($endDate)->year;
                $expectedDate = Carbon::parse($request->expected_date)->copy();
                $currentDate = Carbon::parse($expectedDate)->setYear($startYear);

                while ($currentDate->year <= $endYear) {
                    $this->storeInflows($request, $currentDate, $startDate, $endDate);
                    $currentDate->addYear();
                }
                break;
            default:
                break;
        }
    }

    public function storeInflows($request, $expectedDate, $startDate = null, $endDate = null)
    {
        $ot = new OtherInflow();
        $ot->organization_id = $request->organization_id;
        $ot->description = $request->description;
        $ot->total_expected_amt = $request->total_amt_breakdown_inp;
        $ot->frequency = $request->frequency;
        $ot->expected_date = $expectedDate;
        $ot->start_date = $startDate;
        $ot->end_date = $endDate;
        $ot->project_id = $request->project_id;
        $ot->customer_id = $request->customer_id;
        $ot->notes = $request->notes;
        $ot->status = $request->status;
        $ot->creator_id = 1;
        $ot->save();
        tracelog($ot, 'created');
        createSignatories($ot, $request);

        $inflowItems = json_decode($request->brk_lines);
        $count = count($inflowItems);
        if ($count > 0) {
            foreach ($inflowItems as $oi) {
                $oii = new OtherInflowItem();
                $oii->organization_id = $ot->organization->id;
                $oii->other_inflow_id = $ot->id;
                $oii->inflow_item = $oi->inflow_item;
                $oii->expected_amt = $oi->expected_amt;
                $oii->save();
                tracelog($oii, 'created');
            }
        }

        if ($ot->status == 'received'){
            $date = $this->faker->dateTimeBetween('-30 days', '+30 days');
            $ot->updateQuietly([
                'received_date' => $date,
                
            ]);
        }
    }
}
