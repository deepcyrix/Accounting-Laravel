<?php

namespace App\Models\Outflows;

use App\Models\Bank;
use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;
use stdClass;

class CheckVoucher extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusSortable;

    protected $fillable = [
        'payment_request_id',
        'organization_id',
        'code',
        'date',
        'payee_id',
        'bank_id',
        'check_num',
        'check_date',
        'receiver',
        'total_amt',
        // 'total_debit',
        // 'total_credit',
        'prep',
        'certifier',
        'tax_code_id',
        'status',
        'creator_id',
        'drafted_date',
        'submitted_date',
        'uploaded_date',
        'approved_date',
    ];

    public $sortable = [
        'payment_request_id',
        'organization_id',
        'code',
        'date',
        'payee_id',
        'bank_id',
        'check_num',
        'check_date',
        'receiver',
        'total_amt',
        // 'total_debit',
        // 'total_credit',
        'prep',
        'certifier',
        'tax_code_id',
        'status',
        'creator_id',
        'drafted_date',
        'submitted_date',
        'uploaded_date',
        'approved_date',
        'created_at',
    ];

    protected $searchableFields = [
        'code',
        'status',
        'payee.first_name',
        'payee.middle_name',
        'payee.last_name',
        'payee.company_name',
        'total_amt',
        'receiver',
    ];

    protected $table = 'check_vouchers';

    protected $casts = [
        'date' => 'date',
        'check_date' => 'date',
        'drafted_date' => 'datetime',
        'submitted_date' => 'datetime',
        'uploaded_date' => 'datetime',
        'approved_date' => 'datetime',
    ];

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function hasFormFile()
    {
        return $this->attachments()->whereType('ff')->exists();
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function getVoucherEntryAttribute()
    {
        return $this->code.'<'.$this->payee?->entry.'>: '.monefy($this->total_amt);
    }

    public function getVoucherDetailAttribute()
    {
        return '<'.$this->payee?->entry.'>: '.monefy($this->total_amt);
    }

    public function currentStatus()
    {
        $value = null;
        switch ($this->status) {
            case 'draft':
                $value = 'Draft';
                break;
            case 'submitted':
                $value = 'For Approval';
                break;
            case 'uploaded':
                $value = 'Approved';
                break;
            case 'approved':
                $value = 'Closed';
                break;
            default:
                'None';
        }
        $result = new stdClass();
        $result->name = $value;

        return $result;
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function signatories()
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
    }

    public function paymentRequest()
    {
        return $this->belongsTo(PaymentRequest::class);
    }

    public function payee()
    {
        return $this->belongsTo(Vendor::class, 'payee_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function checkItems()
    {
        return $this->hasMany(CheckItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function hasExistingRelatedToPaymentRequest()
    {
        $pr = 0;
        if ($this->paymentRequest) {
            $pr = $this->paymentRequest->checkVoucher()->count();
        }

        return $pr > 0 ? true : false;
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            foreach ($model->checkItems as $entry) {
                $entry->delete();
            }
        });

        static::forceDeleted(function ($model) {
            $model->attachments()->delete();

            foreach ($model->checkItems()->withTrashed()->get() as $entry) {
                $entry->forceDelete();
            }
        });

        static::restoring(function ($model) {
            foreach ($model->checkItems()->withTrashed()->get() as $entry) {
                $entry->restore();
            }
        });

        static::creating(function ($model) {
            $baseCode = 'CHV'.date('ymd');
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode.str_pad($num, 6, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode.str_pad($num, 6, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
