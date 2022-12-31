<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\ModuleVerb;

use App\Models\Module;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ModuleVerbTest extends TestCase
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
    public function it_gets_module_verbs_list()
    {
        $moduleVerbs = ModuleVerb::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.module-verbs.index'));

        $response->assertOk()->assertSee($moduleVerbs[0]->name);
    }

    /**
     * @test
     */
    public function it_stores_the_module_verb()
    {
        $data = ModuleVerb::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.module-verbs.store'), $data);

        $this->assertDatabaseHas('module_verbs', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_module_verb()
    {
        $moduleVerb = ModuleVerb::factory()->create();

        $module = Module::factory()->create();

        $data = [
            'name' => $this->faker->name,
            'module_id' => $module->id,
        ];

        $response = $this->putJson(
            route('api.module-verbs.update', $moduleVerb),
            $data
        );

        $data['id'] = $moduleVerb->id;

        $this->assertDatabaseHas('module_verbs', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_module_verb()
    {
        $moduleVerb = ModuleVerb::factory()->create();

        $response = $this->deleteJson(
            route('api.module-verbs.destroy', $moduleVerb)
        );

        $this->assertModelMissing($moduleVerb);

        $response->assertNoContent();
    }
}
