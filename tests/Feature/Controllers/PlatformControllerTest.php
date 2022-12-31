<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Platform;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PlatformControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(
            User::factory()->create(['email' => 'admin@admin.com'])
        );

        $this->seed(\Database\Seeders\PermissionsSeeder::class);

        $this->withoutExceptionHandling();
    }

    /**
     * @test
     */
    public function it_displays_index_view_with_platforms()
    {
        $platforms = Platform::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('deep.platforms.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.platforms.index')
            ->assertViewHas('platforms');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_platform()
    {
        $response = $this->get(route('deep.platforms.create'));

        $response->assertOk()->assertViewIs('app.platforms.create');
    }

    /**
     * @test
     */
    public function it_stores_the_platform()
    {
        $data = Platform::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('deep.platforms.store'), $data);

        unset($data['code']);

        $this->assertDatabaseHas('platforms', $data);

        $platform = Platform::latest('id')->first();

        $response->assertRedirect(route('deep.platforms.edit', $platform));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_platform()
    {
        $platform = Platform::factory()->create();

        $response = $this->get(route('deep.platforms.show', $platform));

        $response
            ->assertOk()
            ->assertViewIs('app.platforms.show')
            ->assertViewHas('platform');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_platform()
    {
        $platform = Platform::factory()->create();

        $response = $this->get(route('deep.platforms.edit', $platform));

        $response
            ->assertOk()
            ->assertViewIs('app.platforms.edit')
            ->assertViewHas('platform');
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

        $response = $this->put(route('deep.platforms.update', $platform), $data);

        unset($data['code']);

        $data['id'] = $platform->id;

        $this->assertDatabaseHas('platforms', $data);

        $response->assertRedirect(route('deep.platforms.edit', $platform));
    }

    /**
     * @test
     */
    public function it_deletes_the_platform()
    {
        $platform = Platform::factory()->create();

        $response = $this->delete(route('deep.platforms.destroy', $platform));

        $response->assertRedirect(route('deep.platforms.index'));

        $this->assertSoftDeleted($platform);
    }
}
