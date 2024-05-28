<?php

namespace Tests\Browser\Pages;

use App\Models\User;
use Laravel\Dusk\Browser;

class LoginPage extends Page
{
    /**
     * Get the URL for the page.
     *
     * @return string
     */
    public function url()
    {
        return '/login';
    }

    /**
     * Abstract the Login functionality.
     *
     * @param  \Laravel\Dusk\Browser  $browser
     * @param  string  $name
     * @return void
     */
    public function loginUser(Browser $browser)
    {
        $browser->assertPathIs($this->url());
        $browser->loginAs(User::find(1));
        // $this->browse(function (Browser $browser) {
        //     $user = User::where('email', 'cyrus@shepherdscribe.com')->firstOrFail();
        //     $dashboardRouteString = '/home'; //Change this as necessary
        //     $browser->loginAs($user)->visit($dashboardRouteString)->assertSee('back');
        // });
    }
}
