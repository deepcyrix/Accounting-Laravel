<?php

uses(\Tests\DuskTestCase::class);
test('toggle dark mode', function () {
    $user = User::find(1);
    $this->browse(function ($browser) use ($user) {
        $browser->loginAs($user)
            ->visit('/deep/home');
    });
});

use \Tests\Browser\User;
