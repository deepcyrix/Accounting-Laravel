<?php

namespace App\Policies;

use App\Models\Inflows\ServiceItem;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ServiceItemPolicy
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
        return $user->hasPermissionTo('list service-items');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Inflows\ServiceItem  $serviceItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ServiceItem $serviceItem)
    {
        return $user->hasPermissionTo('view service-items');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create service-items');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Inflows\ServiceItem  $serviceItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ServiceItem $serviceItem)
    {
        return $user->hasPermissionTo('update service-items');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Inflows\ServiceItem  $serviceItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ServiceItem $serviceItem)
    {
        return $user->hasPermissionTo('delete service-items');
    }

    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-delete service-items');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Inflows\ServiceItem  $serviceItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ServiceItem $serviceItem)
    {
        return $user->hasPermissionTo('restore service-items');
    }

    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore service-items');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Inflows\ServiceItem  $serviceItem
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ServiceItem $serviceItem)
    {
        return $user->hasPermissionTo('permanent-delete service-items');
    }

    public function forceDeleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-permanent-delete service-items');
    }
}
