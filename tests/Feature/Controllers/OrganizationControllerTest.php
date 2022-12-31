<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Organization;

use App\Models\Platform;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrganizationControllerTest extends TestCase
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
    public function it_displays_index_view_with_organizations()
    {
        $organizations = Organization::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('organizations.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.organizations.index')
            ->assertViewHas('organizations');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_organization()
    {
        $response = $this->get(route('organizations.create'));

        $response->assertOk()->assertViewIs('app.organizations.create');
    }

    /**
     * @test
     */
    public function it_stores_the_organization()
    {
        $data = Organization::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('organizations.store'), $data);

        $this->assertDatabaseHas('organizations', $data);

        $organization = Organization::latest('id')->first();

        $response->assertRedirect(route('organizations.edit', $organization));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_organization()
    {
        $organization = Organization::factory()->create();

        $response = $this->get(route('organizations.show', $organization));

        $response
            ->assertOk()
            ->assertViewIs('app.organizations.show')
            ->assertViewHas('organization');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_organization()
    {
        $organization = Organization::factory()->create();

        $response = $this->get(route('organizations.edit', $organization));

        $response
            ->assertOk()
            ->assertViewIs('app.organizations.edit')
            ->assertViewHas('organization');
    }

    /**
     * @test
     */
    public function it_updates_the_organization()
    {
        $organization = Organization::factory()->create();

        $platform = Platform::factory()->create();

        $data = [
            'name' => $this->faker->name,
            'platform_id' => $platform->id,
        ];

        $response = $this->put(
            route('organizations.update', $organization),
            $data
        );

        $data['id'] = $organization->id;

        $this->assertDatabaseHas('organizations', $data);

        $response->assertRedirect(route('organizations.edit', $organization));
    }

    /**
     * @test
     */
    public function it_deletes_the_organization()
    {
        $organization = Organization::factory()->create();

        $response = $this->delete(
            route('organizations.destroy', $organization)
        );

        $response->assertRedirect(route('organizations.index'));

        $this->assertModelMissing($organization);
    }
}
