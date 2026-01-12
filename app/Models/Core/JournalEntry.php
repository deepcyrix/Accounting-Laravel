<?php

namespace App\Models\Core;

use App\Models\MediaFile;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\StatusFlag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class JournalEntry extends Model
{

    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'code',

        'description',
        'journal_date',
        'posting_date',
        'posting_status',
        'debit_amount',
        'credit_amount',

        'journable_id',
        'journable_type',
    ];

    protected $casts = [
        'journal_date' => 'datetime',
    ];

    protected $searchableFields = ['code', 'description', 'journable.code'];


    public function getRouteJeidLinkAttribute()
    {
        if ($this->journable) {
            return route(
                'portal.journal-entries.show',
                [
                    'journal_entry' => $this,
                    'model' => encrypt(get_class($this->journable)),
                    'id' => encrypt($this->journable->code)
                ]
            );
        } else {
            return route(
                'portal.manual-journals.show',
                [
                    'journal_entry' => $this,
                ]
            );
        }
        
    }

    /**
     * Accessors for counterparty presence
     */
    public function getHasCustomerAttribute(): bool
    {
        $line = $this->lines()->select('customer_id')->first();

        return $line && !is_null($line->customer_id);
    }

    public function getHasVendorAttribute(): bool
    {
        $line = $this->lines()->select('vendor_id')->first();

        return $line && !is_null($line->vendor_id);
    }


    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Polymorphic relation to any document model (Invoice, PaymentRequest, etc.)
     */
    public function journable()
    {
        return $this->morphTo();
    }

    public function statusFlags(): MorphMany
    {
        return $this->morphMany(StatusFlag::class, 'flaggable');
    }

    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable')
                    ->withTimestamps();
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function currentStatus()
    {
        return $this->statusFlags()->latest('id')->first();
    }

    public function latestForPostingStatus()
    {
        return $this->morphOne(StatusFlag::class, 'flaggable')
            ->where('name', 'For Posting')
            ->latest();
    }

    public function latestPostedStatus()
    {
        return $this->morphOne(StatusFlag::class, 'flaggable')
            ->where('name', 'Posted')
            ->latest();
    }

    public function latestStatus()
    {
        return $this->morphOne(StatusFlag::class, 'flaggable')->latestOfMany();
    }

    public function lines()
    {
        return $this->hasMany(JournalEntryLine::class);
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

    public function getTableName()
    {
        return $this->category.'_'.$this->getTable();
    }

    public function getReviewers()
    {
        $latestReviews = $this->reviews()
            ->select('id','reviewer_id','decision','reviewed_at')
            ->orderBy('reviewed_at', 'desc')
            ->whereIn('decision', ['approved', 'needs_revision'])
            ->get()
            ->groupBy('reviewer_id')
            ->map->first(); // each reviewer → latest review

        return $latestReviews;
    }

    public function allReviewersApproved(): bool
    {
        // 1. Get all reviews grouped by reviewer
        $latestReviews = $this->getReviewers();

        // If no reviewers exist, return false
        if ($latestReviews->count() === 0) {
            return false;
        }

        // All latest decisions must be "approved"
        return $latestReviews->every(function ($review) {
            return $review->decision === 'approved';
        });
    }


    /**
     * Custom Events
     */
    protected $observables = [
        'mirrorSourceDocCategory',
    ];

    public function mirrorSourceDocCategory()
    {
        $this->fireModelEvent('mirrorSourceDocCategory');
    }


    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode(
                    model: $model, 
                    prefix: 'JE', 
                    hasSoftDelete: false,
                );
            });
        });

        static::created(function ($model){
            $model->mirrorSourceDocCategory();
        });
    }



}
