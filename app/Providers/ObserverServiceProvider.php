<?php

namespace App\Providers;

use App\Models\Approver;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\CollectionHistory;
use App\Models\Inflows\DebitNote;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\ServiceItem;
use App\Models\InvoiceEmailSetting;
use App\Models\OrgProfile;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use App\Models\PaymentTerm;
use App\Models\Project;
use App\Models\Vendor;
use App\Observers\BankingObserver;
use App\Observers\BankReconObserver;
use App\Observers\CategoryTagObserver;
use App\Observers\CollectionHistoryObserver;
use App\Observers\DocumentStampObserver;
use App\Observers\FundObserver;
use App\Observers\InflowObserver;
use App\Observers\MasterlistObserver;
use App\Observers\MorphObserver;
use App\Observers\NotifObserver;
use App\Observers\OrgSettingObserver;
use App\Observers\PaymentRequestObserver;
use App\Observers\SettingLogObserver;
use Illuminate\Support\ServiceProvider;

class ObserverServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        self::registerInflowObserver();
        self::registerOutflowObserver();
        self::registerFundObserver();
        self::registerBankingObserver();
        self::registerCoreObserver();
        self::notifPaymentReceived();
        self::manageOrganization();
        //More Observers here
    }

    private static function registerInflowObserver()
    {
        /** @var \Illuminate\Database\Eloquent\Model[] $models */
        $models = [
            // SalesOrder::class,
            // Invoice::class,
            AcknowledgementReceipt::class,
            OtherInflow::class,
            // ...... more models here
        ];

        $subModels = [
            CollectionHistory::class,
            // ...... more models here
        ];

        $morphModels = [
            //Inflows
            Invoice::class,

            DebitNote::class,
            OtherInflow::class,
        ];

        $otherMorph = [
            \App\Models\Inflows\OtherInflowPeriod::class,
        ];

        foreach ($models as $model) {
            $model::observe(InflowObserver::class);
            $model::observe(DocumentStampObserver::class);
        }

        foreach ($subModels as $subModel) {
            $subModel::observe(CollectionHistoryObserver::class);
        }

        foreach ($otherMorph as $model) {
            $model::observe(MorphObserver::class);
        }

        foreach ($morphModels as $model) {
            $model::observe(MorphObserver::class);
            $model::observe(DocumentStampObserver::class);
            $model::observe(CategoryTagObserver::class);
        }
    }

    private static function registerOutflowObserver()
    {
        // Not General for CRUD
        $modelsCustom = [
            //Outflows
            PaymentRequest::class,
            CashAdvance::class,
            ProjectCashAdvance::class,
            CashVoucher::class,
            CheckVoucher::class,
            PettyCashVoucher::class,
            TelexVoucher::class,
            Voucher::class,
            BudgetAllocation::class,
            // ...... more models here
        ];

        $modelsBudgetAlloc = [
            \App\Models\Outflows\BudgetAllocationPeriod::class,
        ];

        foreach ($modelsCustom as $model) {
            $model::observe(MorphObserver::class);
            $model::observe(DocumentStampObserver::class);
            $model::observe(CategoryTagObserver::class);
        }

        foreach ($modelsBudgetAlloc as $model) {
            $model::observe(MorphObserver::class);
            $model::observe(DocumentStampObserver::class);
        }

        // PDF Cache management for PaymentRequest
        PaymentRequest::observe(PaymentRequestObserver::class);
    }

    private static function registerFundObserver()
    {
        /** @var \Illuminate\Database\Eloquent\Model[] $models */
        $models = [
            \App\Models\Funds\Custodian::class,
            \App\Models\Funds\FundAccount::class,
            \App\Models\Funds\FundTransaction::class,
            // ...... more models here
        ];

        foreach ($models as $model) {
            $model::observe(FundObserver::class);
        }
    }

    private static function registerBankingObserver()
    {
        /** @var \Illuminate\Database\Eloquent\Model[] $models */
        $models = [
            \App\Models\Banking\BankAccount::class,
            \App\Models\Banking\BankTransaction::class,
            \App\Models\Banking\BankRecon::class,
            // ...... more models here
        ];

        $reconModels = [
            //Outflows
            PaymentRequest::class,
            CashVoucher::class,
            CheckVoucher::class,
            PettyCashVoucher::class,
            TelexVoucher::class,
            Voucher::class,
            BudgetAllocation::class,
            BudgetAllocationPeriod::class,

            // Inflows
            Invoice::class,
            AcknowledgementReceipt::class,
            OtherInflow::class,
        ];

        foreach ($models as $model) {
            $model::observe(BankingObserver::class);
        }

        foreach ($reconModels as $model) {
            $model::observe(BankReconObserver::class);
        }
    }

    private static function registerCoreObserver()
    {
        $models = [
            \App\Models\Core\JournalEntry::class,
            // ...... more models here
        ];

        $reconModels = [
            //Outflows
            PaymentRequest::class,
            CashVoucher::class,
            CheckVoucher::class,
            PettyCashVoucher::class,
            TelexVoucher::class,
            Voucher::class,
            BudgetAllocation::class,
            BudgetAllocationPeriod::class,
            // Inflows
            Invoice::class,
            AcknowledgementReceipt::class,
            OtherInflow::class,
        ];

        $logModels = [
            // Accounting
            \App\Models\Core\JournalEntry::class,
            \App\Models\Core\JournalEntryLine::class,
            // ...... more models here
        ];

        foreach ($models as $model) {
            $model::observe(CategoryTagObserver::class);
        }

        foreach ($reconModels as $model) {
            $model::observe(\App\Observers\JournalEntryLinkedObserver::class);
        }

        foreach($logModels as $model) {
            $model::observe(\App\Observers\ActivityLogDetailObserver::class);
        }
    }

    /////////////////////////////////////////////
    /// Observer for notification received or ///
    /// collected payment                     ///
    /////////////////////////////////////////////
    private static function notifPaymentReceived()
    {
        /** @var \Illuminate\Database\Eloquent\Model[] $models */
        $models = [
            Invoice::class,
            // ...... more models here
        ];

        foreach ($models as $model) {
            $model::observe(NotifObserver::class);
        }
    }

    /////////////////////////////////////////////
    /// Observer for manage Organization      ///
    /////////////////////////////////////////////

    private static function manageOrganization()
    {
        /** @var \Illuminate\Database\Eloquent\Model[] $models */
        $models = [
            OrgProfile::class,
            InvoiceEmailSetting::class,
            // ...... more models here
        ];

        // Log each column
        foreach ($models as $model) {
            $model::observe(SettingLogObserver::class);
        }

        // Setting Related Model
        $modelSettings = [
            PaymentTerm::class,
            DefaultSignatory::class,
            Approver::class,
            // ...... more models here
        ];

        // Log per Entry
        foreach ($modelSettings as $model) {
            $model::observe(OrgSettingObserver::class);
        }

        // Masterlist Related models
        $modelMasterlists = [
            Customer::class,
            Vendor::class,
            Project::class,
            ProductItem::class,
            ServiceItem::class,
            // ...... more models here
        ];
        // Log per Entry
        foreach ($modelMasterlists as $model) {
            $model::observe(MasterlistObserver::class);
        }

    }
}
