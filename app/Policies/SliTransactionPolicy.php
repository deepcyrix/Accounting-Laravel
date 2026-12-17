<?php

namespace App\Policies;

use App\Models\Outflows\SliTransaction;
use App\Models\User;

class SliTransactionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list sli-transactions');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create sli-transactions');
    }

    public function update(User $user, SliTransaction $sliTransaction): bool
    {
        return $user->hasPermissionTo('update sli-transactions');
    }

    public function delete(User $user, SliTransaction $sliTransaction): bool
    {
        return $user->hasPermissionTo('delete sli-transactions');
    }

    public function import(User $user): bool
    {
        return $user->hasPermissionTo('import sli-transactions');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export sli-transactions');
    }
}
