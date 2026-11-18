<?php

namespace App\Models\Inflows;

use App\Concerns\ApprovableTrait;
use App\Concerns\AssigneeAndReviewTrait;
use App\Concerns\BranchCodeTrait;
use App\Concerns\Core\HasPermissionTrait;
use App\Concerns\PdfDocumentSettingTrait;
use App\Concerns\StatusFlagTrait;
use App\Models\Address;
use App\Models\Core\Category;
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
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Kyslik\ColumnSortable\Sortable;

class SalesOrder extends Model
{
    use ApprovableTrait;
    use AssigneeAndReviewTrait;
    use BranchCodeTrait;
    use HasFactory, OrganizationTrait, Searchable, SoftDeletes, Sortable, StatusSortable;
    use HasPermissionTrait;
    use PdfDocumentSettingTrait;
    use StatusFlagTrait;

    protected $connection = 'mysql';

    protected $fillable = [
        'organization_id',
        'organization_branch_id',
        'code',
        'code_optional',
        'date',
        'amount',
        'category',
        'customer_id',
        'attachment',
        'uploaded_date',
        'uuid',
        'creator_id',
        'project_id',
        'address_id',
    ];

    protected $searchableFields = [
        'statusFlags.name',
        'customer.first_name',
        'customer.middle_name',
        'customer.last_name',
        'customer.company_name',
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

    public function getCategoryFolderAttribute(): string
    {
        return match ($this->category) {
            'sales' => 'sales-orders',
            'service' => 'job-orders',
        };
    }

    public function getDocumentTypeAttribute()
    {
        return match ($this->category) {
            'sales' => 'sales-orders',
            'service' => 'job-orders',
        };
    }

    public function attachmentFormFile()
    {
        return $this->morphOne(MediaFile::class, 'mediable')
            ->whereType('ff')
            ->latestOfMany();
    }

    public function scopeCategoryWide($query, $category)
    {
        return $query->where('category', $category);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class)->latest();
    }

    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable')
                    // ->withPivot('outstanding_amount', 'allocated_amount') // Add pivot columns
            ->withTimestamps();
    }

    public function salesOrderItems(): HasMany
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

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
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
        return $this->category == 'service' ? 'job_orders' : $this->getTable();
    }

    public function submitted()
    {
        $this->fireModelEvent('submitted');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::beginTransaction();
            try {
                $categoryMap = [
                    'sales' => 'SO',
                    'service' => 'JO',
                ];
                $model->code = generateModelCode(
                    $model,
                    $categoryMap[$model->category],
                    true,
                    'category',
                    $model->category
                );
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                report($e);
                throw $e;
            }
        });

        static::created(function ($model) {
            createMoneyable($model);
        });

        static::deleting(function ($model) {
            $model->handleDeleting();
        });

        static::forceDeleted(function ($model) {
            $model->handleForceDeleting();
        });

        static::restoring(function ($model) {
            $model->handleRestoring();
        });
    }

    private function handleDeleting()
    {
        foreach ($this->salesOrderItems as $entry) {
            $entry->delete();
        }

        if ($this->invoice) {
            $status = new StatusFlag([
                'name' => 'Approved by client',
                'remarks' => 'Sales Order has been marked approved by client',
            ]);
            $this->statusFlags()->save($status);

            $invoice = $this->invoice;
            $invoice->sales_order_id = null;
            $invoice->save();

            tracelog($this, "unlinked to related invoice #$invoice->code");
            tracelog($invoice, "unlinked to related order #$this->code");
        }
    }

    private function handleForceDeleting()
    {
        $this->attachments()->delete();

        foreach ($this->salesOrderItems()->withTrashed()->get() as $entry) {
            $entry->forceDelete();
        }

        foreach ($this->signatories as $entry) {
            $entry->forceDelete();
        }

        foreach ($this->statusFlags as $entry) {
            $entry->delete();
        }
    }

    private function handleRestoring()
    {
        foreach ($this->salesOrderItems()->withTrashed()->get() as $entry) {
            $entry->restore();
        }
    }
}
