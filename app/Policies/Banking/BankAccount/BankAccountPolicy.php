<?php

namespace App\Policies\Banking\BankAccount;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BankAccountPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list bank-accounts');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view bank-accounts');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create bank-accounts');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update bank-accounts');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete bank-accounts');
    }

    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete bank-accounts');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete bank-accounts');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete bank-accounts');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete bank-accounts');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore bank-accounts');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore bank-accounts');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import bank-accounts');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export bank-accounts');
    }
}
