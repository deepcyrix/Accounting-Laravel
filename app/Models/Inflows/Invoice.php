<?php

namespace App\Models\Inflows;

use App\Models\Customer;
use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Models\User;
use App\Policies\ProgressBillingInvoicePolicy;
use App\Policies\SalesInvoicePolicy;
use App\Policies\ServiceInvoicePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class Invoice extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusSortable;

    protected $fillable = [
        'organization_id',
        'customer_id',
        'sales_order_id',
        'code',
        'inv_date',
        'due_date',
        'vatable',
        'exvat',
        'vat',
        'vatz',
        'vatx',
        'wth',
        'subtotal',
        'subtotal_sales',
        'total',
        'ewt',
        'partial_payment',
        'ptd',
        'balance',
        'status',
        'public_notes',
        'private_notes',
        'project_id',
        'attachment',
        'uploaded_date',
        'uuid',
        'category',
    ];

    protected $searchableFields = [
        'code',
        'total',
        'created_at',
        'inv_date',
        'due_date',
        'project.name',
        'customer.first_name',
        'customer.middle_name',
        'customer.last_name',
        'collection_status',
        'statusFlags.name',
    ];
    protected $sortable = [
        'organization_id',
        'customer_id',
        'sales_order_id',
        'code',
        'inv_date',
        'due_date',
        'vatable',
        'exvat',
        'vat',
        'vatz',
        'vatx',
        'wth',
        'subtotal',
        'subtotal_sales',
        'total',
        'ewt',
        'partial_payment',
        'ptd',
        'balance',
        'status',
        'public_notes',
        'private_notes',
        'project_id',
        'attachment',
        'uploaded_date',
        'uuid',
        'created_at',
    ];

    protected $casts = [
        'inv_date' => 'date',
        // 'due_date' => 'date',
        'uploaded_date' => 'datetime',
    ];

    // protected $observables = ['uploaded', 'submitted'];
    protected $appends = ['viewProject', 'viewCustomer'];

    public function getFirstDiscountAttribute()
    {
        return $this->discounts[0] ?? null;
    }

    public function getViewProjectAttribute()
    {
        return $this->project?->name;
    }

    public function getViewCustomerAttribute()
    {
        return $this->customer?->entry;
    }

    public function getExVatValueAttribute()
    {
        $amount = $this->histories?->sum('amount');
        $vat = $amount * (12 / 112);
        $result = $amount - $vat;

        return round($result, 2);
    }

    public function getVatValueAttribute()
    {
        $amount = $this->histories?->sum('amount');
        $result = $amount * (12 / 112);

        return round($result, 2);
    }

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

    public function hasEwtFile()
    {
        return $this->attachments()
            ->where('remarks', 'LIKE', '%Tax certificate%')->first() ? true : false;
    }

    public function getEwtUuidAttribute()
    {
        return $this->attachments()
            ->where('remarks', 'LIKE', '%Tax certificate%')
            ->first()?->uuid;
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function signatories()
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function TaxCode()
    {
        return $this->belongsTo(TaxCode::class);
    }

    public function statusFlags()
    {
        return $this->morphMany(StatusFlag::class, 'flaggable');
    }

    public function currentStatus()
    {
        return $this->statusFlags()->latest('id')->first();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // public function histories()
    // {
    //     return $this->hasMany(CollectionHistory::class);
    // }
    public function histories()
    {
        return $this->belongsToMany(CollectionHistory::class)->withPivot('amount');
    }

    public function overpayment()
    {
        return $this->hasOne(Overpayment::class);
    }

    public function discounts()
    {
        return $this->hasMany(Discount::class);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function invoiceDocs()
    {
        return $this->hasMany(InvoiceDoc::class);
    }

    public function downpayments()
    {
        return $this->hasMany(Downpayment::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function scopeCategoryWide($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeRangeWide($query, $start, $end)
    {
        return $query->whereBetween('created_at', [$start, $end]);
    }

    public function creator()
    {
        return $this->belongsTo(User::class);
    }

    /**Start Custom Events here for observer*/
    protected $observables = ['received'];

    public function received()
    {
        $this->fireModelEvent('received');
    }

    /**End Custom Events here for observer*/
    public function getTableName()
    {
        return $this->category . '_' . $this->getTable();
    }

    protected function getPolicyFor($ability)
    {
        $category = $this->category;

        switch ($category) {
            case 'sales':
                return SalesInvoicePolicy::class;
            case 'service':
                return ServiceInvoicePolicy::class;
            case 'progress-billing':
                return ProgressBillingInvoicePolicy::class;
            default:
                return InvoicePolicy::class;
        }
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $categoryMap = [
                'sales' => 'SLI',
                'service' => 'SVI',
                'progress-billing' => 'PBI',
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
            foreach ($model->invoiceItems as $entry) {
                $entry->delete();
            }

            //Invoice will unrelated to Sales Order
            if ($model->sales_order_id != null) {
                $order = $model->salesOrder;
                $status = new StatusFlag([
                    'name' => 'Approved by client',
                    'remarks' => 'Sales Order has been marked approved by client',
                ]);
                $order->statusFlags()->save($status);
                $model->sales_order_id = null;
                $model->save();
                tracelog($model, "dislinked to related order #$order->code");
                tracelog($order, "dislinked to related invoice #$model->code");
            }
        });
        static::forceDeleting(function ($model) {
            $model->attachments()->delete();

            foreach ($model->invoiceItems()->withTrashed()->get() as $entry) {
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
            foreach ($model->invoiceItems()->withTrashed()->get() as $entry) {
                $entry->restore();
            }
        });
    }
}
