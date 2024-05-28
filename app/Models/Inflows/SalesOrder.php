<?php

namespace App\Models\Inflows;

use App\Models\Customer;
use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\StatusFlag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class SalesOrder extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusSortable;
    use OrganizationTrait;

    protected $connection = 'mysql';

    protected $fillable = [
        'organization_id',
        'code',
        'date',
        'amount',
        'category',
        'customer_id',
        'attachment',
        'uploaded_date',
        'uuid',
        'creator_id',
        'project_id',
    ];

    protected $searchableFields = [
        'statusFlags.name',
        'customer.first_name',
        'customer.middle_name',
        'customer.last_name',
        'code',
        'amount',
        'date',
    ];
    protected $sortable = [
        'organization_id',
        'code',
        'date',
        'amount',
        'customer_id',
        'attachment',
        'uploaded_date',
        'uuid',
    ];

    protected $table = 'sales_orders';

    protected $casts = [
        'date' => 'date',
        'uploaded_date' => 'datetime',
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

    public function scopeCategoryWide($query, $category)
    {
        return $query->where('category', $category);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class)->latest();
    }

    public function statusFlags() : MorphMany
    {
        return $this->morphMany(StatusFlag::class, 'flaggable');
    }

    public function currentStatus()
    {
        return $this->statusFlags()->latest('id')->first();
    }

    public function salesOrderItems()
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    public function serviceItems()
    {
        return $this->hasMany(ServiceItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function signatories()
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function getTableName()
    {
        if ($this->category == 'service') {
            return 'job_orders';
        }

        return $this->getTable();
    }

    /**Start Custom Events here */
    // public function drafted()
    // {
    //     $this->fireModelEvent('drafted');
    // }

    // public function uploaded()
    // {
    //     $this->fill([
    //         'inflow_status_id' => 2,
    //         'uploaded_date' => date('Y-m-d H:i:s'),
    //     ]);
    //     $this->saveQuietly(); // Prevents model from events such as udpated or created
    //     $this->fireModelEvent('uploaded');
    // }

    public function submitted()
    {
        $this->fireModelEvent('submitted');
    }
    /**End Custom Events here */

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $categoryMap = [
                'sales' => 'SO',
                'service' => 'JO',
            ];

            $baseCode = $categoryMap[$model->category] . date('ymd');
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

        //observer for model after soft deleting will also delete the child related data
        static::deleting(function ($model) {
            foreach ($model->salesOrderItems as $entry) {
                $entry->delete();
            }

            if ($model->invoice) {
                $status = new StatusFlag([
                    'name' => 'Approved by client',
                    'remarks' => 'Sales Order has been marked approved by client',
                ]);
                $model->statusFlags()->save($status);
                $invoice = $model->invoice;
                $invoice->sales_order_id = null;
                $invoice->save();
                tracelog($model, "unlinked to related invoice #$invoice->code");
                tracelog($invoice, "unlinked to related order #$model->code");
            }
        });
        static::forceDeleted(function ($model) {
            $model->attachments()->delete();
            foreach ($model->salesOrderItems()->withTrashed()->get() as $entry) {
                $entry->forceDelete();
            }

            foreach ($model->signatories as $entry) {
                $entry->forceDelete();
            }

            foreach ($model->statusFlags as $entry) {
                $entry->delete();
            }
        });
        //observer for model after restoring will also restore the child related data
        static::restoring(function ($model) {
            foreach ($model->salesOrderItems()->withTrashed()->get() as $entry) {
                $entry->restore();
            }
        });
    }
}
