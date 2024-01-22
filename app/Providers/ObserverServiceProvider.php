<?php

namespace App\Providers;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\CollectionHistory;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\SalesOrder;
use App\Observers\BankingObserver;
use App\Observers\FundObserver;
use App\Observers\InflowObserver;
use App\Observers\NotifObserver;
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
        self::registerFundObserver();
        self::registerBankingObserver();
        self::notifPaymentReceived();
        //More Observers here
    }

    private static function registerInflowObserver()
    {
        /** @var \Illuminate\Database\Eloquent\Model[] $MODELS */
        $models = [
            // SalesOrder::class,
            // Invoice::class,
            AcknowledgementReceipt::class,
            OtherInflow::class,
            // ...... more models here
        ];

        foreach ($models as $model) {
            $model::observe(InflowObserver::class);
        }
    }

    private static function registerFundObserver()
    {
        /** @var \Illuminate\Database\Eloquent\Model[] $MODELS */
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
        /** @var \Illuminate\Database\Eloquent\Model[] $MODELS */
        $models = [
            \App\Models\Banking\BankAccount::class,
            \App\Models\Banking\BankTransaction::class,
            // ...... more models here
        ];

        foreach ($models as $model) {
            $model::observe(BankingObserver::class);
        }
    }

    /////////////////////////////////////////////
    /// Observer for notification received or ///
    /// collected payment                     ///
    /////////////////////////////////////////////
    private static function notifPaymentReceived()
    {
        /** @var \Illuminate\Database\Eloquent\Model[] $MODELS */
        $models = [
            Invoice::class
            // ...... more models here
        ];

        foreach ($models as $model) {
            $model::observe(NotifObserver::class);
        }
    }   
}
