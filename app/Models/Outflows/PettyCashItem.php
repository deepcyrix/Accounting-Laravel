<?php

namespace App\Models\Outflows;

use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Outflows\Concerns\HasItemTaxCode;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class PettyCashItem extends Model
{
    use HasFactory;
    use HasItemTaxCode;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'petty_cash_voucher_id',
        'name',
        'amt',
        'uuid',
        'vat_type',
        'tax_code_id',
        'attachment',
        'organization_id',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'petty_cash_items';

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function getFolderAttribute(): string
    {
        return "Outflows";
    }
    
    public function getParentFolderAttribute(): string
    {
        return optional($this->pettyCashVoucher)->code
            ? 'petty-cash-vouchers/' . obfuscate($this->pettyCashVoucher->code) . '/'
            : '';
    }

    public function pettyCashVoucher()
    {
        return $this->belongsTo(PettyCashVoucher::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public static function boot()
    {
        parent::boot();

        static::forceDeleting(function ($model){
            foreach ($model->attachments()->whereType('sf')->get() as $attachment) {
                if ($attachment && sftpFileExists($attachment->attachment)) {
                    deleteSftpFile($attachment->attachment);
                }
                $attachment->delete();
            }
        });

        static::forceDeleted(function ($model) {
            $model->attachments()->delete();
        });

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $prefix = 'PCI'.$model->petty_cash_voucher_id;
                $tableField = 'petty_cash_voucher_id';
                $fieldId = $model->petty_cash_voucher_id;
                $model->code = generateModelCode($model, $prefix, true, $tableField, $fieldId);
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
