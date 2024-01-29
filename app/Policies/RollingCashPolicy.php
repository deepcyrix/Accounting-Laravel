<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RollingCashPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list rolling-cash-forecasts');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view rolling-cash-forecasts');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create rolling-cash-forecasts');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update rolling-cash-forecasts');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete rolling-cash-forecasts');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete rolling-cash-forecasts');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete rolling-cash-forecasts');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete rolling-cash-forecasts');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore rolling-cash-forecasts');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore rolling-cash-forecasts');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import rolling-cash-forecasts');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export rolling-cash-forecasts');
    }
}
