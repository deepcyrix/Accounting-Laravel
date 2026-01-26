<?php

namespace App\Models\Core\Settings;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DefaultAssignee extends Model
{
    protected $fillable = [
        'code',
        'organization_id',
        'type',
        'enabled',
        'document_type', // e.g payment-request, invoices etc.
        'user_ids',      // JSON array of user IDs
        'creator_id',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'enabled' => 'boolean',
        'user_ids' => 'array',  // Automatically cast to/from array
    ];

    /**
     * Relationships
     */

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Get assigned users as User model instances
     */
    public function getAssignedUsers()
    {
        if (!$this->user_ids || empty($this->user_ids)) {
            return collect();
        }

        return User::whereIn('id', $this->user_ids)->get();
    }

    /**
     * Assign users (accepts array of user IDs)
     */
    public function assignUsers(array $userIds)
    {
        $this->update(['user_ids' => $userIds]);
    }

    /**
     * Add a user to the assignment
     */
    public function addUser(int $userId)
    {
        $userIds = $this->user_ids ?? [];
        if (!in_array($userId, $userIds)) {
            $userIds[] = $userId;
            $this->update(['user_ids' => $userIds]);
        }
    }

    /**
     * Remove a user from the assignment
     */
    public function removeUser(int $userId)
    {
        $userIds = $this->user_ids ?? [];
        $userIds = array_filter($userIds, fn($id) => $id !== $userId);
        $this->update(['user_ids' => array_values($userIds)]);
    }


    /**
     * Scopes
     */

    public function scopeEnabled($query)
    {
        return $query->where('enabled', true);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Helpers
     */

    public function isEnabled(): bool
    {
        return (bool) $this->enabled;
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'DA', false);
            });
        });
    }
}
