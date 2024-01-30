<?php

namespace App\Policies;

use App\Models\Outflows\ProjectCashAdvance;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectCashAdvancePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the module can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list project-cash-advances');
    }

    /**
     * Determine whether the module can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ProjectCashAdvance  $model
     * @return mixed
     */
    public function view(User $user, ProjectCashAdvance $model)
    {
        return $user->hasPermissionTo('view project-cash-advances');
    }

    /**
     * Determine whether the module can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create project-cash-advances');
    }

    /**
     * Determine whether the module can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ProjectCashAdvance  $model
     * @return mixed
     */
    public function update(User $user, ProjectCashAdvance $model)
    {
        return $user->hasPermissionTo('update project-cash-advances');
    }

    /**
     * Determine whether the module can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ProjectCashAdvance  $model
     * @return mixed
     */
    public function delete(User $user, ProjectCashAdvance $model)
    {
        return $user->hasPermissionTo('delete project-cash-advances');
    }

    /**
     * Determine whether the user can access the archives of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ProjectCashAdvance  $model
     * @return mixed
     */
    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete project-cash-advances');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\CashAdvance  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-delete project-cash-advances');
    }

    public function restore(User $user, ProjectCashAdvance $model)
    {
        return $user->hasPermissionTo('restore project-cash-advances');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ProjectCashAdvance  $salesOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore project-cash-advances');
    }

    /**
     * Determine whether the module can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\ProjectCashAdvance  $model
     * @return mixed
     */
    public function forceDelete(User $user, ProjectCashAdvance $model)
    {
        return $user->hasPermissionTo('permanent-delete project-cash-advances');
    }

    public function forceDeleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-permanent-delete project-cash-advances');
    }
}
