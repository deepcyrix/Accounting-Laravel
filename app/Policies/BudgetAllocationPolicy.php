<?php

namespace App\Policies;

use App\Models\Outflows\BudgetAllocation;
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
        return $user->hasPermissionTo('list budget-allocations');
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
        return $user->hasPermissionTo('view budget-allocations');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create budget-allocations');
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
        return $user->hasPermissionTo('update budget-allocations');
    }

    /**
     * Determine whether the module can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\BudgetAllocation  $model
     * @return mixed
     */
    public function delete(User $user, BudgetAllocation $model)
    {
        return $user->hasPermissionTo('delete budget-allocations');
    }

    /**
     * Determine whether the user can access the archives of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\BudgetAllocation  $model
     * @return mixed
     */
    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete budget-allocations');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\BudgetAllocation  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-delete budget-allocations');
    }

    public function restore(User $user, BudgetAllocation $model)
    {
        return $user->hasPermissionTo('restore budget-allocations');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PaymentRequest  $salesOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore budget-allocations');
    }

    /**
     * Determine whether the module can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PaymentRequest  $model
     * @return mixed
     */
    public function forceDelete(User $user, BudgetAllocation $model)
    {
        return $user->hasPermissionTo('permanent-delete budget-allocations');
    }

    public function forceDeleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-permanent-delete budget-allocations');
    }
}
