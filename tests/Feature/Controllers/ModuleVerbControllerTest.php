<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Verb;

use App\Models\Module;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ModuleVerbControllerTest extends TestCase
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
    public function it_displays_index_view_with_module_verbs()
    {
        $moduleVerbs = Verb::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('module-verbs.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.module_verbs.index')
            ->assertViewHas('moduleVerbs');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_module_verb()
    {
        $response = $this->get(route('module-verbs.create'));

        $response->assertOk()->assertViewIs('app.module_verbs.create');
    }

    /**
     * @test
     */
    public function it_stores_the_module_verb()
    {
        $data = Verb::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('module-verbs.store'), $data);

        $this->assertDatabaseHas('module_verbs', $data);

        $moduleVerb = Verb::latest('id')->first();

        $response->assertRedirect(route('module-verbs.edit', $moduleVerb));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_module_verb()
    {
        $moduleVerb = Verb::factory()->create();

        $response = $this->get(route('module-verbs.show', $moduleVerb));

        $response
            ->assertOk()
            ->assertViewIs('app.module_verbs.show')
            ->assertViewHas('moduleVerb');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_module_verb()
    {
        $moduleVerb = Verb::factory()->create();

        $response = $this->get(route('module-verbs.edit', $moduleVerb));

        $response
            ->assertOk()
            ->assertViewIs('app.module_verbs.edit')
            ->assertViewHas('moduleVerb');
    }

    /**
     * @test
     */
    public function it_updates_the_module_verb()
    {
        $moduleVerb = Verb::factory()->create();

        $module = Module::factory()->create();

        $data = [
            'name' => $this->faker->name,
            'module_id' => $module->id,
        ];

        $response = $this->put(
            route('module-verbs.update', $moduleVerb),
            $data
        );

        $data['id'] = $moduleVerb->id;

        $this->assertDatabaseHas('module_verbs', $data);

        $response->assertRedirect(route('module-verbs.edit', $moduleVerb));
    }

    /**
     * @test
     */
    public function it_deletes_the_module_verb()
    {
        $moduleVerb = Verb::factory()->create();

        $response = $this->delete(route('module-verbs.destroy', $moduleVerb));

        $response->assertRedirect(route('module-verbs.index'));

        $this->assertModelMissing($moduleVerb);
    }
}
