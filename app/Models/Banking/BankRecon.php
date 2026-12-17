<?php

namespace App\Models\Banking;

use App\Models\Organization;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BankRecon extends Model
{
    use HasFactory;
    use Searchable;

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
                $model->code = generateModelShortCode(
                    $model, 
                    $baseCode, 
                    false,
                );
            });
        });

        static::deleting(function ($model) {
            DB::transaction(function () use ($model) {
                $bankTransaction = $model->bankTransactions;

                // Get related entries before detaching
                $otherInflows = $bankTransaction->otherInflows()->get();
                $budgetAllocations = $bankTransaction->budgetAllocations()->get();

                // detach all related entries
                $bankTransaction->paymentRequests()->detach();
                $bankTransaction->budgetAllocations()->detach();
                $bankTransaction->sliTransactions()->detach();
                $bankTransaction->invoices()->detach();
                $bankTransaction->acknowledgementReceipts()->detach();
                $bankTransaction->otherInflows()->detach();
                $bankTransaction->cashVouchers()->detach();
                $bankTransaction->checkVouchers()->detach();
                $bankTransaction->telexVouchers()->detach();
                $bankTransaction->disbursementVouchers()->detach();

                // Revert status for otherInflows
                foreach ($otherInflows as $otherInflow) {
                    $otherInflow->revertStatus();
                }

                // Revert status for budgetAllocations
                foreach ($budgetAllocations as $budgetAllocation) {
                    $budgetAllocation->revertStatus();
                }

                // clear the bank_recon_id from this transaction
                $bankTransaction->update([
                    'bank_recon_id' => null,
                    'recon_status' => 'unreconciled'
                ]);
            });
        });
    }
}
