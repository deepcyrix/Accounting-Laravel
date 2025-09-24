<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SalesSummaryReportPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list sales-summaries');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export sales-summaries');
    }
}
