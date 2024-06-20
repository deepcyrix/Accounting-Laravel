<?php

namespace Database\Factories\Outflows;

use App\Models\Outflows\AllocationItem;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Project;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Outflows\BudgetAllocation>
 */
class BudgetAllocationFactory extends Factory
{
    protected $withRepeat = true;

    /** @var Collection|array */
    protected $items = [];

    /**
    * Indicate to set an organization.
    */
    public function organization($organization): Factory
    {
        return $this->state(function (array $attributes) use($organization) {
            $vendors = Vendor::where('organization_id' , $organization)
                ->with('projects')
                ->get();
            if ($vendors->count() >= 10) { //upto 10 existing vendor
                $vendor = $vendors->random();
            } else {
                $vendor = Vendor::factory()->create(['organization_id' => $organization]);
            }

            $projects = $vendor->projects;
            if ($projects->count() >= 3) { // upto 10 existing project
                $project = $projects->random();
            }
            else {
                $project = Project::factory()->for($vendor)->create(['organization_id' => $organization]);
            }
            
            return [
                'organization_id' => $organization,
                'payee_id' => $vendor->id,
                'project_id' => $project->id,
            ];
        })->afterCreating(function (BudgetAllocation $ba) use ($organization) {
            $ba->payee->update(['organization_id' => $organization]);
            $ba->project->update(['organization_id' => $organization]);
        });
    }

    public function definition()
    {
        $startDate = $this->faker->dateTimeBetween('-1 year', '+1 year');
        $endDate = clone $startDate;
        $endDate->modify($this->faker->randomElement(['+1 week', '+3 days', '+1 month', '+3 months', '+1 year']));
        $status = $this->faker->randomElement(['active', 'processed']);
        $processedDate = $status === 'processed' ? $this->faker->dateTime()->format('Y-m-d') : null;

        return [
            'organization_id' => 1,
            'creator_id' => 1,
            'project_id' => Project::factory(),
            'payee_id' => Vendor::factory(),

            'code' => date('ymd') . str_pad(mt_rand(1000, 9999), 6, '0', STR_PAD_LEFT),
            'requestor' => $this->faker->name(),
            'purpose' => $this->faker->sentence(),
            'request_date' => $this->faker->dateTimeBetween('-1 year', '+1 year')->format('Y-m-d'),

            'total_amt' => 0,
            'status' => $status,
            'approx_date' => $this->faker->dateTimeBetween(Carbon::parse($startDate), Carbon::parse($endDate))->format('Y-m-d'),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'frequency' => $this->faker->randomElement(['onetime', 'daily', 'weekly', 'monthly', 'quarterly', 'yearly']),

            'processed_date' => $processedDate,
            'notes' => $this->faker->sentence(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (BudgetAllocation $ba) {
            dump($ba->allocationItems->count());
            if ($ba->allocationItems->count() == 0) {
                dump('Added allocation item');
                AllocationItem::factory()->count(mt_rand(1, 10))->create([
                    'organization_id' => $ba->organization->id,
                    'budget_allocation_id' => $ba->id,
                ])->each(function ($ba_item) use ($ba) {
                    $ba->updateQuietly(['total_amt' => $ba->total_amt + $ba_item->approx_amt]);
                });
            }

            if ($ba->frequency == 'onetime') {
                return;
            }

            if ($ba->frequency == 'daily') {
                $interval = Carbon::parse($ba->start_date)->diffInDays($ba->end_date);
                $entriesCount = $interval + 1;
                for ($i = 0; $i < $entriesCount; $i++) {
                    $currentDate = Carbon::parse($ba->startDate)->copy()->addDays($i);

                    $this->createExisting($ba, $currentDate);
                }

                return;
            }

            if ($ba->frequency == 'monthly') {
                dump('reached montly');
                $currentDate = Carbon::parse($ba->approx_date)->copy();
                $selectedDay = $currentDate->day;

                while ($currentDate->lte(Carbon::parse($ba->end_date))) {
                    if ($currentDate->day === $selectedDay) {
                        $this->createExisting($ba, $currentDate);
                    }
                    $currentDate->addMonth();
                }
            }

            if ($ba->frequency == 'weekly') {
                dump('reached weekly');
                $currentDate = Carbon::parse($ba->start_date)->copy();
                $selectedWeekday = rand(1, 7);
                $x = $currentDate->addDay();

                while ($currentDate->lte(Carbon::parse($ba->end_date))) {
                    if ($currentDate->format('N') == $selectedWeekday) {
                        $this->createExisting($ba, $currentDate);
                    }
                    $currentDate->addDay();
                }
            }

            // if ($ba->frequency == 'quarterly') {
            //     dump('reached quarterly');
            //     $approxDate = Carbon::parse($ba->approx_date);
            //     $recurrences = getQuarterlyRecurrences($ba->startDate, $ba->endDate, $approxDate);
            //     foreach ($recurrences as $recurrence) {
            //         $this->createExisting($ba, Carbon::parse($recurrence));
            //     }

            //     return;
            // }

            // if ($ba->frequency == 'yearly') {
            //     dump('reached yearly');
            //     $startYear = Carbon::parse($ba->startDate)->year;
            //     $endYear = Carbon::parse($ba->endDate)->year;
            //     $approxDate = Carbon::parse($ba->approx_date)->copy();
            //     $currentDate = Carbon::parse($approxDate)->setYear($startYear);

            //     while ($currentDate->year <= $endYear) {
            //         $this->createExisting($ba, $currentDate);
            //         $currentDate->addYear();
            //     }
            // }
        });
    }

    private function createExisting($budgetAllocation, $approxDate)
    {
        $newBa = BudgetAllocation::query()->create(array_merge($budgetAllocation->only([
            'organization_id',
            'creator_id',
            'project_id',
            'payee_id',
            'code',
            'requestor',
            'request_date',
            'total_amt',
            'start_date',
            'end_date',
            'processed_date',
            'notes',
            'purpose',
            'frequency',
            'status',
        ]), ['approx_date' => $approxDate->toDateString()]));

        $allocationItems = AllocationItem::query()->whereBudgetAllocationId($budgetAllocation->id)->get();

        $allocationItems->each(function ($b) use ($newBa) {
            $newBa->allocationItems()->create([
                'organization_id' => $b->organization_id,
                'budget_allocation_id' => $b->budget_allocation_id,
                'code' => $b->code,
                'ref_no' => $b->ref_no,
                'allocation_item' => $b->allocation_item,
                'approx_amt' => $b->approx_amt,
            ]);
        });
    }
}
