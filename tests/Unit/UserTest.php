<?php

namespace Tests\Unit;

// use PHPUnit\Framework\TestCase;

use App\Models\User;
use test\Factory;
use Tests\TestCase;
use Tests\Unit\DateTime;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Validation\ValidationException;

class UserTest extends TestCase
{
    use RefreshDatabase, WithFaker;
    /**
     * A basic unit test example.
     *
     * @return void
     */
    public function test_login_form()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    /** @test */
    public function a_user_can_update_only_unique_email()
    {
        $this->handleExceptions([ValidationException::class]);

        $otherUser = User::factory()->create();

        $user = $this->signIn();
        $attributes = [
            'email' => $otherUser->email
        ];

        $response = $this->json('put', 'user/profile-information', $attributes);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('email');
    }
}
