<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpenseSummaryReportPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list expense-summaries');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export expense-summaries');
    }
}
