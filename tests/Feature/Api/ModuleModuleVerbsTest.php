<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Module;
use App\Models\Verb;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ModuleVerbsTest extends TestCase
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
    public function it_gets_module_module_verbs()
    {
        $module = Module::factory()->create();
        $moduleVerbs = Verb::factory()
            ->count(2)
            ->create([
                'module_id' => $module->id,
            ]);

        $response = $this->getJson(
            route('api.modules.module-verbs.index', $module)
        );

        $response->assertOk()->assertSee($moduleVerbs[0]->name);
    }

    /**
     * @test
     */
    public function it_stores_the_module_module_verbs()
    {
        $module = Module::factory()->create();
        $data = Verb::factory()
            ->make([
                'module_id' => $module->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.modules.module-verbs.store', $module),
            $data
        );

        $this->assertDatabaseHas('module_verbs', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $moduleVerb = Verb::latest('id')->first();

        $this->assertEquals($module->id, $moduleVerb->module_id);
    }
}
