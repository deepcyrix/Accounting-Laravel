<?php

// use PHPUnit\Framework\TestCase;
use App\Models\User;
use Illuminate\Validation\ValidationException;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);
uses(\Illuminate\Foundation\Testing\WithFaker::class);

test('login form', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

/* @test */
// public function a_user_can_update_only_unique_email()
// {
//     $this->handleExceptions([ValidationException::class]);
//     $otherUser = User::factory()->create();
//     $user = $this->signIn();
//     $attributes = [
//         'email' => $otherUser->email,
//     ];
//     $response = $this->json('put', 'user/profile-information', $attributes);
//     $response->assertStatus(422);
//     $response->assertJsonValidationErrors('email');
// }
