<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CashPositionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list cashpositions');
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionTo('view cashpositions');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create cashpositions');
    }

    public function update(User $user): bool
    {
        return $user->hasPermissionTo('update cashpositions');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermissionTo('delete cashpositions');
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasPermissionTo('permanent-delete cashpositions');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-delete cashpositions');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-permanent-delete cashpositions');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermissionTo('restore cashpositions');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('batch-restore cashpositions');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import cashpositions');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export cashpositions');
    }
}
