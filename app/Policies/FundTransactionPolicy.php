<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FundTransactionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list fundtransactions');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view fundtransactions');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create fundtransactions');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update fundtransactions');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete fundtransactions');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete fundtransactions');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete fundtransactions');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete fundtransactions');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore fundtransactions');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore fundtransactions');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import fundtransactions');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export fundtransactions');
    }
}
