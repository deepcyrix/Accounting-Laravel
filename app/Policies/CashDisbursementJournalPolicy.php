<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CashDisbursementJournalPolicy
{
    use HandlesAuthorization;

    use HandlesAuthorization;
    
    
    /**
     * Determine whether the user can view any models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list cash-disbursement-journals');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user)
    {
        return $user->hasPermissionTo('view cash-disbursement-journals');
    }

    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export cash-disbursement-journals');
    }
}
