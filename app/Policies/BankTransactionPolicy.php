<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BankTransactionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list banktransactions');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view banktransactions');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create banktransactions');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update banktransactions');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete banktransactions');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete banktransactions');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete banktransactions');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete banktransactions');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore banktransactions');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore banktransactions');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import banktransactions');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export banktransactions');
    }
}
