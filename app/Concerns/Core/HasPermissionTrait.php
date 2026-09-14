<?php

namespace App\Concerns\Core;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

trait HasPermissionTrait
{

    /**
     * Conditionally filter query based on user permissions.
     * If user has ANY of the given permissions: return all data (no filter)
     * If user has NONE of the permissions: filter by creator_id (show only own records)
     *
     * @param  Builder        $query
     * @param  string|array   $permissions
     * @param  User|null      $user
     * @return Builder
     */
    public function scopeWhenUserHasAnyPermission(
        Builder $query,
        string|array $permissions,
        ?User $user = null
    ): Builder {
        $user ??= auser();

        // Backoffice users bypass permission check — always see all data
        if ($user && $user->type === 'backoffice') {
            return $query;
        }

        $permissions = (array) $permissions;

        // If user doesn't have any of the permissions, filter by creator_id
        if (! $user || ! $user->hasAnyPermission($permissions)) {
            return $query->where('creator_id', $user->id);
        }

        // User has permission, return all data (no filter)
        return $query;
    }
}
