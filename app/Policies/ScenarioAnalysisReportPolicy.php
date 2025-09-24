<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ScenarioAnalysisReportPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list scenario-analysis');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export scenario-analysis');
    }
}
