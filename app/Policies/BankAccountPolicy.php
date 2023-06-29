<?php

namespace App\Policies;

use App\Models\Banking\BankAccount;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BankAccountPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list bankaccounts');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view bankaccounts');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create bankaccounts');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update bankaccounts');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete bankaccounts');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete bankaccounts');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete bankaccounts');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete bankaccounts');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore bankaccounts');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore bankaccounts');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import bankaccounts');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export bankaccounts');
    }
}
