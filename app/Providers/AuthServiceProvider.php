<?php

namespace App\Providers;

use App\Http\Controllers\Reports\SalesDetailController;
use App\Models\User;
use App\Policies\AgingReportPolicy;
use App\Policies\ApAgingReportPolicy;
use App\Policies\ArcReportPolicy;
use App\Policies\BankAccountPolicy;
use App\Policies\BankTransactionPolicy;
use App\Policies\BirForm2307Policy;
use App\Policies\CashDisbursementJournalPolicy;
use App\Policies\CashFlowSummaryPolicy;
use App\Policies\CashPositionPolicy;
use App\Policies\CashReceiptJournalPolicy;
use App\Policies\CollectionSummaryReportPolicy;
use App\Policies\CwtSummaryReportPolicy;
use App\Policies\ExpenseSummaryReportPolicy;
use App\Policies\GeneralLedgerSummaryPolicy;
use App\Policies\JobOrderPolicy;
use App\Policies\ManualJournalPolicy;
use App\Policies\OverpaymentPolicy;
use App\Policies\PaymentListingReportPolicy;
use App\Policies\ProgressBillingInvoicePolicy;
use App\Policies\PurchaseJournalPolicy;
use App\Policies\RollingCashPolicy;
use App\Policies\SalesInvoicePolicy;
use App\Policies\SalesJournalPolicy;
use App\Policies\SalesOrderPolicy;
use App\Policies\SalesReconReportPolicy;
use App\Policies\SalesSummaryReportPolicy;
use App\Policies\ScenarioAnalysisReportPolicy;
use App\Policies\ServiceInvoicePolicy;
use App\Policies\TrialBalancePolicy;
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

        //BIR Forms
        BirForm2307Policy::class => BirForm2307Policy::class,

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
        ExpenseSummaryReportPolicy::class => ExpenseSummaryReportPolicy::class,
        SalesSummaryReportPolicy::class => SalesSummaryReportPolicy::class,
        SalesReconReportPolicy::class => SalesReconReportPolicy::class,
        SalesDetailController::class => SalesDetailController::class,
        ScenarioAnalysisReportPolicy::class => ScenarioAnalysisReportPolicy::class,
        TrialBalancePolicy::class => TrialBalancePolicy::class,
        GeneralLedgerSummaryPolicy::class => GeneralLedgerSummaryPolicy::class,
        SalesJournalPolicy::class => SalesJournalPolicy::class,
        CashReceiptJournalPolicy::class => CashReceiptJournalPolicy::class,
        PurchaseJournalPolicy::class => PurchaseJournalPolicy::class,
        CashDisbursementJournalPolicy::class => CashDisbursementJournalPolicy::class,
        ManualJournalPolicy::class => ManualJournalPolicy::class,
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
            if ($user->hasRole('Administrator')) {
                return true;
            }

            if ($user->type === 'backoffice') {
                return true;
            }

            return null;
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
