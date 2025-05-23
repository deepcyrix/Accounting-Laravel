<?php

namespace App\Models\Inflows;

use App\Models\Approvable;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\StatusFlag;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class DebitNote extends Model
{
    use HasFactory, OrganizationTrait, Searchable;
    use SoftDeletes;
    use StatusSortable;

    protected $fillable = [
        'code',
        'organization_id',
        'invoice_id',
        'date',
        'reason',
        'total_amount',
        'issuer_first_name',
        'issuer_last_name',
        'issuer_title',
        'issuer_organization',
        'receiver_name',
        'receiver_address'
    ];

    protected $searchableFields = ['*'];

    protected $casts = [
        'date' => 'date',
    ];

    protected $appends = ['issuer_full_name'];

    protected $observables = ['approved'];

    public function getIssuerFullNameAttribute()
    {
        $fullName = $this->issuer_first_name ? trim("{$this->issuer_first_name} {$this->issuer_last_name}") : '';

        return $fullName !== '' ? $fullName : null;
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function debitItems()
    {
        return $this->hasMany(DebitNoteItem::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Morph relationships
     */
    public function statusFlags(): MorphMany
    {
        return $this->morphMany(StatusFlag::class, 'flaggable');
    }

    public function approvers(): MorphMany
    {
        return $this->morphMany(Approvable::class, 'approvable');
    }

    public function currentStatus()
    {
        return $this->statusFlags()->latest('id')->first();
    }

    public function latestStatus()
    {
        return $this->morphOne(StatusFlag::class, 'flaggable')->latestOfMany();
    }

    /**
     * Custom Events
     */
    public function approved()
    {
        $this->fireModelEvent('approved');
    }


    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'DN', true);
            });
        });

        static::deleting(function ($model) {
            foreach ($model->debitItems as $entry) {
                $entry->delete();
            }
        });
        static::restoring(function ($model) {});
    }
    
}
