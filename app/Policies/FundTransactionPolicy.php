<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FundTransactionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list fund-transactions');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view fund-transactions');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create fund-transactions');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update fund-transactions');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete fund-transactions');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete fund-transactions');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete fund-transactions');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete fund-transactions');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore fund-transactions');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore fund-transactions');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import fund-transactions');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export fund-transactions');
    }
}
