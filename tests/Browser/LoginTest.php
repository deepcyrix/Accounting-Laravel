<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Tests\Browser\Pages\LoginPage;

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
