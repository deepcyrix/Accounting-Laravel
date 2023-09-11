<?php

namespace Tests\Browser;

use Tests\DuskTestCase;

class DashboardTest extends DuskTestCase
{
    /**
     * A Dusk test example.
     *
     * @return void
     */
    public function testToggleDarkMode()
    {
        $user = User::find(1);
        $this->browse(function ($browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/deep/home');
        });
    }
}
