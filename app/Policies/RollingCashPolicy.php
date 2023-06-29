<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RollingCashPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list rollingcashforecasts');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view rollingcashforecasts');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create rollingcashforecasts');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update rollingcashforecasts');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete rollingcashforecasts');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete rollingcashforecasts');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete rollingcashforecasts');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete rollingcashforecasts');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore rollingcashforecasts');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore rollingcashforecasts');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import rollingcashforecasts');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export rollingcashforecasts');
    }
}
