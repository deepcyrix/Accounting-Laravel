<?php

namespace Tests\Feature\Controllers\Deep\Inflows;

use App\Models\Inflows\OtherInflow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Testing\File;
use Illuminate\Http\Testing\FileFactory;
use Tests\TestCase;

class OtherInflowsControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // $this->actingAs(
        //     so::factory()->create(['email' => 'admin@admin.com'])
        // );

        $this->signIn();
        $this->seed(\Database\Seeders\ProjectSeeder::class);
        $this->seed(\Database\Seeders\CustomerSeeder::class);
        $this->withoutExceptionHandling();
    }

    public function test_displays_index_view_with_other_inflow()
    {
        $otherinflows = OtherInflow::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('deep.other-inflows.index')); //make sure the route is correct

        $response
            ->assertOk()
            ->assertViewIs('deep.inflows.other-inflows.index') //Make sure the file is located correctly
            ->assertViewHas('otherinflows');
    }

    public function test_stores_the_other_inflow()
    {
        $frequency = $this->faker->randomElement(['onetime','daily','weekly','monthly','quarterly','yearly']);
        $weekday = null;
        if($frequency == 'onetime'){
            $expected_date = date('Y-m-d');
            $range_date = null;
        }
        else if($frequency == "weekly"){
            $weekday = $this->faker->randomElement(['1','2','3','4','5','6','7']);
            $startDate = $this->faker->dateTimeBetween('-1 month', 'now');
            $endDate = $this->faker->dateTimeBetween($startDate, '+1 month');
            $arr = array($startDate->format('m/d/Y'), $endDate->format('m/d/Y'));
            $range_date = implode(' - ', $arr);
        }
        else {
            $startDate = $this->faker->dateTimeBetween('-1 month', 'now');
            $endDate = $this->faker->dateTimeBetween($startDate, '+1 month');
            $arr = array($startDate->format('m/d/Y'), $endDate->format('m/d/Y'));
            $range_date = implode(' - ', $arr);
        }

        $brk_lines = [[
            'inflow_item' => $this->faker->text(5),
            'expected_amt' => $this->faker->randomNumber(2)
        ]];

        $brk_lines = [[
            'inflow_item' => $this->faker->text(5),
            'expected_amt' => $this->faker->randomNumber(3),
        ]];

        $data = OtherInflow::factory()
            ->make([
                'frequency' => $frequency,
                'range_date' => $range_date ?? null,
                'start_date' => null,
                'end_date' => null,
                'project' => "1",
                'customer' => $this->faker->randomElement(['1','2','3','4','5']),
                'brk_lines' => json_encode($brk_lines),
                'total_amt_breakdown_inp' => $this->faker->randomNumber(3),
                'weekday' => $weekday ?? null
                ]) //needs improvement on other frequency
            ->toArray();
        $response = $this->post(route('deep.other-inflows.store'), $data);

        $ot = OtherInflow::latest('id')->first();
        //assert that it gets the latest data first
        $this->assertDatabaseHas('other_inflows',['code'=> $ot->code]);

    }

    public function test_updates_the_other_inflow()
    {
        $ot = OtherInflow::factory()->create();
        $brk_lines = [[
            'inflow_item' => $this->faker->text(5),
            'expected_amt' => $this->faker->randomNumber(3),
        ]];
        $data = OtherInflow::factory()
        ->make([
            'brk_lines' => json_encode($brk_lines),
            'total_amt_breakdown_inp' => $this->faker->randomNumber(3),
            'start_date' => null,
            'end_date' => null
        ])
        ->toArray();

        $response = $this->put(route('deep.other-inflows.update', vaultin($ot->code)), $data);

        $data['id'] = $ot->id;

        $this->assertDatabaseHas('other_inflows', ['id'=>$data['id']]);

        //cannot assert url due to enequal vaultin or encryption code
        //$response->assertRedirect(route('deep.acknowledgement-receipts.show', vaultin($receipt->code)));
    }

    public function test_soft_deletes_the_other_inflows()
    {
        $ot = OtherInflow::factory()->create();

        $response = $this->delete(route('deep.other-inflows.destroy', $ot));

        $response->assertRedirect(route('deep.other-inflows.index'));
        //This is for soft delete
        $this->assertSoftDeleted('other_inflows',['id'=>$ot->id]);
    }

    public function test_restore_the_other_inflow()
    {
        $ot = OtherInflow::factory()->create();

        $response = $this->delete(route('deep.other-inflows.destroy', $ot));

        $response->assertRedirect(route('deep.other-inflows.index'));
        //This is for soft delete
        $this->assertSoftDeleted('other_inflows',['id'=>$ot->id]);

        //Check if it can view the archives first
        $response = $this->get(route('deep.other-inflows.archives'));
        $response
            ->assertOk()
            ->assertViewIs('deep.inflows.other-inflows.archives');

        $response = $this->get(route('deep.other-inflows.restore',$ot->id));

        $response->assertRedirect(route('deep.other-inflows.archives'));
        //This is for normal delete
        $this->assertDatabaseHas('other_inflows',['id'=>$ot->id, 'deleted_at'=>null]);
    }

    public function test_force_deletes_the_other_inflow()
    {
        $ot = OtherInflow::factory()->create();

        $response = $this->delete(route('deep.other-inflows.destroy', $ot));

        $response->assertRedirect(route('deep.other-inflows.index'));
        //This is for soft delete
        $this->assertSoftDeleted('other_inflows',['id'=>$ot->id]);

        //Check if it can view the archives first
        $response = $this->get(route('deep.other-inflows.archives'));
        $response
            ->assertOk()
            ->assertViewIs('deep.inflows.other-inflows.archives');

        $response = $this->delete(route('deep.other-inflows.forceDelete',$ot->id));

        $response->assertRedirect(route('deep.other-inflows.archives'));
        //This is for normal delete
        $this->assertModelMissing($ot);
    }

}
