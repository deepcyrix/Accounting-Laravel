<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CashPositionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list cash-positions');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view cash-positions');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create cash-positions');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update cash-positions');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete cash-positions');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete cash-positions');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete cash-positions');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete cash-positions');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore cash-positions');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore cash-positions');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import cash-positions');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export cash-positions');
    }
}
