<?php

namespace App\Providers;

use App\Policies\AgingReportPolicy;
use App\Policies\ArcReportPolicy;
use App\Policies\CashPositionPolicy;
use App\Policies\OverpaymentPolicy;
use App\Policies\RollingCashPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Models\Inflows\AcknowledgementReceipt' => 'App\Policies\AckReceiptPolicy',
        CashPositionPolicy::class => CashPositionPolicy::class,
        RollingCashPolicy::class => RollingCashPolicy::class,
        AgingReportPolicy::class => AgingReportPolicy::class,
        ArcReportPolicy::class => ArcReportPolicy::class,
        OverpaymentPolicy::class => OverpaymentPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        // Automatically finding the Policies
        Gate::guessPolicyNamesUsing(function ($modelClass) {
            return 'App\\Policies\\' . class_basename($modelClass) . 'Policy';
        });

        $this->registerPolicies();

        // Implicitly grant "Super Admin" role all permission checks using can()
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Administrator') ? true : null;
        });

        Gate::define('viewWebSocketsDashboard', function ($user = null) {
            if ($user != null) {
                return in_array($user->email, [
                    'cyrus@shepherdscribe.com',
                ]);
            }
        });
    }
}
