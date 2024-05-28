<?php

uses(\Tests\DuskTestCase::class);
use App\Models\User;

test('user login', function () {
    $user = User::find(1);
    $this->browse(function ($browser) use ($user) {
        $browser->loginAs($user)
            ->visit('/deep/home')
            ->assertSee('Dashboard');
    });
});
