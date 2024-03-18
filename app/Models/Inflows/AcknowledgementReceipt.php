<?php

namespace App\Models\Inflows;

use App\Models\Bank;
use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\StatusFlag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class AcknowledgementReceipt extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusSortable;

    protected $fillable = [
        'code',
        'organization_id',
        'received_from',
        'amount',
        'bank_id',
        'branch',
        'reference',
        'terms',
        'purpose',
        'receiver',
        'receiver_position',
        'received_date',
        'attachment',
        'uploaded_date',
        'uuid',
        'creator_id',
    ];

    protected $searchableFields = [
        'code',
        'received_from',
        'receiver',
        'amount',
        'reference',
        'purpose',
        'received_date',
    ];
    protected $sortable = [
        'code',
        'organization_id',
        'received_from',
        'amount',
        'bank_id',
        'branch',
        'reference',
        'terms',
        'purpose',
        'receiver',
        'receiver_position',
        'received_date',
        'attachment',
        'uploaded_date',
        'uuid',
    ];

    protected $table = 'acknowledgement_receipts';

    protected $casts = [
        'received_date' => 'date',
        'uploaded_date' => 'datetime',
    ];

    protected $observables = ['uploaded'];

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function signatories()
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function hasFormFile()
    {
        return $this->attachments()->whereType('ff')->exists();
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function statusFlags()
    {
        return $this->morphMany(StatusFlag::class, 'flaggable');
    }

    public function currentStatus()
    {
        return $this->statusFlags()->latest('id')->first();
    }

    /**Start Custom Events here */
    public function uploaded()
    {
        $this->fireModelEvent('uploaded');
    }
    /**End Custom Events here */

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $baseCode = 'AR' . date('ymd');
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode . str_pad($num, 6, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode . str_pad($num, 6, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });

        static::created(function ($model) {
            createMoneyable($model);
        });

        static::deleting(function ($model) {
        });
        static::forceDeleted(function ($model) {
            $model->attachments()->delete();
            foreach ($model->signatories as $entry) {
                $entry->forceDelete();
            }
        });

        //observer for model after restoring will also restore the child related data
        static::restoring(function ($model) {
        });
    }
}
