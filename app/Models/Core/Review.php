<?php

namespace App\Models\Core;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\DB;

class Review extends Model
{
    protected $fillable = [
        'code',
        'organization_id',
        'reviewer_id',
        'creator_id', 
        'decision',
        'description',
        'reviewed_at',
    ];

    protected $dates = ['reviewed_at'];

    public function reviewable(): MorphTo
    {
        return $this->morphTo();
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode(
                    model: $model, 
                    prefix: 'RE', 
                    hasSoftDelete: false,
                );
            });
        });
    }
}
