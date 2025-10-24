<?php

namespace App\Models\Banking;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BankRecon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'bank_account_id',
        'organization_id',
        'status',
        'outstanding_balance',
    ];

    protected $observables = ['reconcile'];

    public function bankTransactions()
    {
        return $this->hasOne(BankTransaction::class);
    }

    public function bankAccount() 
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

     /**Start Custom Events here */

    public function reconcile()
    {
        $this->fireModelEvent('reconciled');
    }
    /**End Custom Events here */

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                // $baseCode = $model->bankAccount?->bank?->alias.substr(decrypt($model->bankAccount?->account_number), -4).$model->bankAccount?->currency_code;
                $baseCode = $model->bankAccount?->bank?->alias.substr(decrypt($model->bankAccount?->account_number), -4);
                // $baseCode = $model->bankTransactions->code;
                $model->code = generateModelCode(
                    $model, 
                    $baseCode, 
                    false,
                );
            });
        });
    }
}
