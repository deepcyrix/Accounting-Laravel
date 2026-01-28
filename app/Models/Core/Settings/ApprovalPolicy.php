<?php

namespace App\Models\Core\Settings;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ApprovalPolicy extends Model
{
    protected $fillable = [
        'code',
        'organization_id',
        'type',
        'min_assignable',
        'max_assignable',
        'required_count',
        'document_type', // e.g payment-request, invoices etc.
        'completion_mode',
        'is_enabled',
    ];

    protected $casts = [
        'min_assignable'  => 'integer',
        'max_assignable'  => 'integer',
        'required_count'  => 'integer',
        'completion_mode' => 'string',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Scopes
     */

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForOrganization($query, int $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }

    /**
     * Policy helpers
     */

    public function requiresAll(): bool
    {
        return $this->completion_mode === 'all';
    }

    public function allowsAny(): bool
    {
        return $this->completion_mode === 'any';
    }

    public function usesQuorum(): bool
    {
        return $this->completion_mode === 'quorum';
    }

    /**
     * Core business logic helper
     *
     * Determines whether the policy is satisfied
     */
    public function isSatisfied(int $totalAssigned, int $completedCount): bool
    {
        if ($totalAssigned < $this->min_assignable) {
            return false;
        }

        if ($this->max_assignable !== null && $totalAssigned > $this->max_assignable) {
            return false;
        }

        return match ($this->completion_mode) {
            'all'    => $completedCount >= $totalAssigned,
            'any'    => $completedCount >= 1,
            'quorum' => $completedCount >= ($this->required_count ?? $totalAssigned),
            default  => false,
        };
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'AP', false);
            });
        });
    }
}
