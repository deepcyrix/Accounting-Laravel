<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CustodianPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list custodians');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view custodians');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create custodians');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update custodians');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete custodians');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete custodians');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete custodians');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete custodians');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore custodians');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore custodians');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import custodians');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export custodians');
    }
}
