<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\AgingReportPolicy;
use App\Policies\ApAgingReportPolicy;
use App\Policies\ArcReportPolicy;
use App\Policies\BankAccountPolicy;
use App\Policies\BankTransactionPolicy;
use App\Policies\CashFlowSummaryPolicy;
use App\Policies\CashPositionPolicy;
use App\Policies\CollectionSummaryReportPolicy;
use App\Policies\CwtSummaryReportPolicy;
use App\Policies\JobOrderPolicy;
use App\Policies\OverpaymentPolicy;
use App\Policies\PaymentListingReportPolicy;
use App\Policies\ProgressBillingInvoicePolicy;
use App\Policies\RollingCashPolicy;
use App\Policies\SalesInvoicePolicy;
use App\Policies\SalesOrderPolicy;
use App\Policies\ServiceInvoicePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array <class-string, class-string>
     */
    protected $policies = [
        //Inflows
        'App\Models\Inflows\AcknowledgementReceipt' => 'App\Policies\AckReceiptPolicy',
        SalesOrderPolicy::class => SalesOrderPolicy::class,
        JobOrderPolicy::class => JobOrderPolicy::class,
        SalesInvoicePolicy::class => SalesInvoicePolicy::class,
        ServiceInvoicePolicy::class => ServiceInvoicePolicy::class,
        ProgressBillingInvoicePolicy::class => ProgressBillingInvoicePolicy::class,

        //Banking
        BankAccountPolicy::class => BankAccountPolicy::class,
        BankTransactionPolicy::class => BankTransactionPolicy::class,
        
        //Reports
        CashPositionPolicy::class => CashPositionPolicy::class,
        CashFlowSummaryPolicy::class => CashFlowSummaryPolicy::class,
        RollingCashPolicy::class => RollingCashPolicy::class,
        AgingReportPolicy::class => AgingReportPolicy::class,
        ApAgingReportPolicy::class => ApAgingReportPolicy::class,
        ArcReportPolicy::class => ArcReportPolicy::class,
        OverpaymentPolicy::class => OverpaymentPolicy::class,
        CollectionSummaryReportPolicy::class => CollectionSummaryReportPolicy::class,
        PaymentListingReportPolicy::class => PaymentListingReportPolicy::class,
        CwtSummaryReportPolicy::class => CwtSummaryReportPolicy::class,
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
            if ($modelClass != 'App\Models\Inflows\Invoice') {
                return 'App\\Policies\\'.class_basename($modelClass).'Policy';
            }
        });

        $this->registerPolicies();

        // Implicitly grant "Super Admin" role all permission checks using can()
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Administrator') ? true : null;
        });

        Gate::define('viewWebSocketsDashboard', function ($user = null) {
            if ($user != null) {
                // return in_array($user->email, [
                //     'code.syvtec@gmail.com',
                // ]);
                return true;
            }
        });

        Gate::define('viewLogViewer', function (?User $user) {
            // return true if the user is allowed access to the Log Viewer
            // return in_array($user->email, [
            //     'code.syvtec@gmail.com',
            // ]);
            return true;
        });
    }
}
