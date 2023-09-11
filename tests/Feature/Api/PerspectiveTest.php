<?php

namespace Tests\Feature\Api;

use App\Models\Perspective;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PerspectiveTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create(['email' => 'admin@admin.com']);

        Sanctum::actingAs($user, [], 'web');

        $this->seed(\Database\Seeders\PermissionsSeeder::class);

        $this->withoutExceptionHandling();
    }

    /**
     * @test
     */
    public function it_gets_perspectives_list()
    {
        $perspectives = Perspective::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.perspectives.index'));

        $response->assertOk()->assertSee($perspectives[0]->name);
    }

    /**
     * @test
     */
    public function it_stores_the_perspective()
    {
        $data = Perspective::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.perspectives.store'), $data);

        $this->assertDatabaseHas('perspectives', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_perspective()
    {
        $perspective = Perspective::factory()->create();

        $data = [
            'name' => $this->faker->name,
        ];

        $response = $this->putJson(
            route('api.perspectives.update', $perspective),
            $data
        );

        $data['id'] = $perspective->id;

        $this->assertDatabaseHas('perspectives', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_perspective()
    {
        $perspective = Perspective::factory()->create();

        $response = $this->deleteJson(
            route('api.perspectives.destroy', $perspective)
        );

        $this->assertModelMissing($perspective);

        $response->assertNoContent();
    }
}
