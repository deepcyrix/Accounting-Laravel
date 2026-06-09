<?php

namespace App\Models\Outflows;

use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class PaymentRequestItem extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'payment_request_id',
        'code',
        'uuid',
        'name',
        'amt',
        'attachment',
        'purpose',
        'organization_id',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'payment_request_items';

    public function getTypeAttribute()
    {
        $types = [
            'vatable' => 'VAT Purchases',
            'vatx' => 'VAT Exempt',
            'vatz' => 'VAT Zero-Rated',
            'nqv' => 'Not Qualified for VAT',
        ];

        return $types[$this->vat_type];
    }

    public function getFolderAttribute(): string
    {
        return "Outflows";
    }

    public function getParentFolderAttribute(): string
    {
        return optional($this->paymentRequest)->code
            ? 'payment-requests/' . obfuscate($this->paymentRequest->code) . '/'
            : '';
    }

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function paymentRequest()
    {
        return $this->belongsTo(PaymentRequest::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public static function boot()
    {
        parent::boot();

        static::forceDeleting(function ($model){
            foreach ($model->attachments()->whereType('sf')->get() as $attachment) {
                if ($attachment->attachment != null) {
                    if ($attachment && sftpFileExists($attachment->attachment)) {
                        deleteSftpFile($attachment->attachment);
                    }
                }
                $attachment->delete();
            }
        });

        static::forceDeleted(function ($model) {
            $model->attachments()->delete();
        });

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $prefix = 'PRI'.$model->payment_request_id;
                $tableField = 'payment_request_id';
                $fieldId = $model->payment_request_id;
                $model->code = generateModelCode($model, $prefix, true, $tableField, $fieldId);
            });
            
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
