<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Platform;
use App\Models\Organization;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PlatformOrganizationsTest extends TestCase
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
    public function it_gets_platform_organizations()
    {
        $platform = Platform::factory()->create();
        $organizations = Organization::factory()
            ->count(2)
            ->create([
                'platform_id' => $platform->id,
            ]);

        $response = $this->getJson(
            route('api.platforms.organizations.index', $platform)
        );

        $response->assertOk()->assertSee($organizations[0]->name);
    }

    /**
     * @test
     */
    public function it_stores_the_platform_organizations()
    {
        $platform = Platform::factory()->create();
        $data = Organization::factory()
            ->make([
                'platform_id' => $platform->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.platforms.organizations.store', $platform),
            $data
        );

        $this->assertDatabaseHas('organizations', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $organization = Organization::latest('id')->first();

        $this->assertEquals($platform->id, $organization->platform_id);
    }
}
