<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FundAccountPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list fund-accounts');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view fund-accounts');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create fund-accounts');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update fund-accounts');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete fund-accounts');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete fund-accounts');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete fund-accounts');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete fund-accounts');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore fund-accounts');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore fund-accounts');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import fund-accounts');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export fund-accounts');
    }
}
