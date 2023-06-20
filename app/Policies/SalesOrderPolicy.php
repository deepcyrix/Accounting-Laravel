<?php

namespace App\Policies;

use App\Models\Inflows\SalesOrder;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SalesOrderPolicy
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
        return $user->hasPermissionTo('list salesorders');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesOrder  $salesOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, SalesOrder $salesOrder)
    {
        return $user->hasPermissionTo('view salesorders');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create salesorders');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesOrder  $salesOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, SalesOrder $salesOrder)
    {
        return $user->hasPermissionTo('update salesorders');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesOrder  $salesOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, SalesOrder $salesOrder)
    {
        return $user->hasPermissionTo('delete salesorders');
    }

    /**
     * Determine whether the user can access the archives of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\CashAdvance  $model
     * @return mixed
     */
    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete salesorders');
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
        return $user->hasPermissionTo('batch-delete salesorders');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesOrder  $salesOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, SalesOrder $salesOrder)
    {
        return $user->hasPermissionTo('restore salesorders');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesOrder  $salesOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore salesorders');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesOrder  $salesOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, SalesOrder $salesOrder)
    {
        return $user->hasPermissionTo('permanent-delete salesorders');
    }

    public function forceDeleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-permanent-delete salesorders');
    }
}
