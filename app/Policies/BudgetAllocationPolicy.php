<?php

namespace App\Policies;

use App\Models\BudgetAllocation;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BudgetAllocationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list budgetallocations');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BudgetAllocation  $budgetAllocation
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, BudgetAllocation $budgetAllocation)
    {
        return $user->hasPermissionTo('view budgetallocations');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create budgetallocations');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BudgetAllocation  $budgetAllocation
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, BudgetAllocation $budgetAllocation)
    {
        return $user->hasPermissionTo('update budgetallocations');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BudgetAllocation  $budgetAllocation
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, BudgetAllocation $budgetAllocation)
    {
        return $user->hasPermissionTo('delete budgetallocations');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BudgetAllocation  $budgetAllocation
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, BudgetAllocation $budgetAllocation)
    {
        return $user->hasPermissionTo('restore budgetallocations');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\BudgetAllocation  $budgetAllocation
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, BudgetAllocation $budgetAllocation)
    {
        //
    }
}
