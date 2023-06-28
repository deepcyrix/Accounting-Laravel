<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FundAccountPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list fundaccounts');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view fundaccounts');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create fundaccounts');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update fundaccounts');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete fundaccounts');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete fundaccounts');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete fundaccounts');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete fundaccounts');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore fundaccounts');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore fundaccounts');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import fundaccounts');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export fundaccounts');
    }
}
