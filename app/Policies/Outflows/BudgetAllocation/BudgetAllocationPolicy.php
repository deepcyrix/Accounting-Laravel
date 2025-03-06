<?php

namespace App\Policies\Outflows\BudgetAllocation;

use App\Models\Outflows\BudgetAllocation;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BudgetAllocationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list budget-allocations');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, BudgetAllocation $budgetAllocation)
    {
        return $user->hasPermissionTo('view budget-allocations');
    }

    /**
     * Determine whether the user can create models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create budget-allocations');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, BudgetAllocation $budgetAllocation)
    {
        return $user->hasPermissionTo('update budget-allocations');
    }

    /**
     * Determine whether the module can delete the model.
     *
     * @return mixed
     */
    public function delete(User $user, BudgetAllocation $model)
    {
        return $user->hasPermissionTo('delete budget-allocations');
    }

    /**
     * Determine whether the user can access the archives of the model.
     *
     * @return mixed
     */
    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete budget-allocations');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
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
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore budget-allocations');
    }

    /**
     * Determine whether the module can permanently delete the model.
     *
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

    public function approve(User $user)
    {
        return $user->hasPermissionTo('approver budget-allocations');
    }
}
