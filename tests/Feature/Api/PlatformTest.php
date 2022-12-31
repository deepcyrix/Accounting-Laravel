<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Platform;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PlatformTest extends TestCase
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
    public function it_gets_platforms_list()
    {
        $platforms = Platform::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.platforms.index'));

        $response->assertOk()->assertSee($platforms[0]->name);
    }

    /**
     * @test
     */
    public function it_stores_the_platform()
    {
        $data = Platform::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.platforms.store'), $data);

        unset($data['code']);

        $this->assertDatabaseHas('platforms', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_platform()
    {
        $platform = Platform::factory()->create();

        $data = [
            'code' => $this->faker->unique->text(255),
            'name' => $this->faker->name,
            'description' => $this->faker->sentence(15),
            'url' => $this->faker->url,
            'logo' => $this->faker->text(255),
        ];

        $response = $this->putJson(
            route('api.platforms.update', $platform),
            $data
        );

        unset($data['code']);

        $data['id'] = $platform->id;

        $this->assertDatabaseHas('platforms', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_platform()
    {
        $platform = Platform::factory()->create();

        $response = $this->deleteJson(
            route('api.platforms.destroy', $platform)
        );

        $this->assertSoftDeleted($platform);

        $response->assertNoContent();
    }
}
