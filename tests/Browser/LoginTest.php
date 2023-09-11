<?php

namespace Tests\Browser;

use App\Models\User;
use Tests\DuskTestCase;

class LoginTest extends DuskTestCase
{
    public function testUserLogin()
    {
        $user = User::find(1);
        $this->browse(function ($browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/deep/home')
                ->assertSee('Dashboard');
        });
    }
}
