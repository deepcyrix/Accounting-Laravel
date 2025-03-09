<?php

namespace App\Policies\Banking\BankTransaction;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BankTransactionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list bank-transactions');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view bank-transactions');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create bank-transactions');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update bank-transactions');
    }

    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete bank-transactions');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete bank-transactions');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete bank-transactions');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete bank-transactions');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete bank-transactions');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore bank-transactions');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore bank-transactions');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import bank-transactions');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export bank-transactions');
    }

    public function reconcile(User $user): bool
    {
        return $user->hasPermissionTo('reconcile bank-transactions');
    }
}
