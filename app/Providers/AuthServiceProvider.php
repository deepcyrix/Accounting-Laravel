<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\AgingReportPolicy;
use App\Policies\ApAgingReportPolicy;
use App\Policies\ArcReportPolicy;
use App\Policies\Banking\BankAccount\BankAccountPolicy;
use App\Policies\Banking\BankTransaction\BankTransactionPolicy;
use App\Policies\CashFlowSummaryPolicy;
use App\Policies\CashPositionPolicy;
use App\Policies\CollectionSummaryReportPolicy;
use App\Policies\Inflows\JobOrder\JobOrderPolicy;
use App\Policies\OverpaymentPolicy;
use App\Policies\PaymentListingReportPolicy;
use App\Policies\Inflows\ProgressBillingInvoice\ProgressBillingInvoicePolicy;
use App\Policies\RollingCashPolicy;
use App\Policies\Inflows\SalesInvoice\SalesInvoicePolicy;
use App\Policies\Inflows\SalesOrder\SalesOrderPolicy;
use App\Policies\Inflows\ServiceInvoice\ServiceInvoicePolicy;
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
        'App\Models\Inflows\AcknowledgementReceipt' => 'App\Policies\Inflows\AcknowledgementReceipt\AckReceiptPolicy',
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
            // Remove the 'App\Models\' namespace to get the relative model path
            $relativeNamespace = str_replace('App\Models\\', '', $modelClass);
            $model = class_basename($modelClass);
        
            // If the model is in the root 'App\Models' directory
            if ($relativeNamespace === $model) {
                return "App\\Policies\\{$model}Policy"; // e.g., 'App\Policies\OrganizationPolicy'
            }
        
            // If the model is in a subfolder (e.g., 'App\Models\Inflows\Invoice')
            return "App\\Policies\\{$relativeNamespace}\\{$model}Policy"; // e.g., 'App\Policies\Inflows\InvoicePolicy'
        });

        $this->registerPolicies();

        // Implicitly grant "Super Admin" role all permission checks using can()
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Administrator') ? true : null;
        });

        Gate::define('viewWebSocketsDashboard', function ($user = null) {
            if ($user != null) {
                return in_array($user->email, [
                    'code.syvtec@gmail.com',
                ]);
            }
        });

        Gate::define('viewLogViewer', function (?User $user) {
            // return true if the user is allowed access to the Log Viewer
            return in_array($user->email, [
                'code.syvtec@gmail.com',
            ]);
        });
    }
}
