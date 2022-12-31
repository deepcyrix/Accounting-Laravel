<?php

namespace App\Policies;

use App\Models\Platform;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PlatformPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the platform can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list platforms');
    }

    /**
     * Determine whether the platform can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Platform  $model
     * @return mixed
     */
    public function view(User $user, Platform $model)
    {
        return $user->hasPermissionTo('view platforms');
    }

    /**
     * Determine whether the platform can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create platforms');
    }

    /**
     * Determine whether the platform can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Platform  $model
     * @return mixed
     */
    public function update(User $user, Platform $model)
    {
        return $user->hasPermissionTo('update platforms');
    }

    /**
     * Determine whether the platform can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Platform  $model
     * @return mixed
     */
    public function delete(User $user, Platform $model)
    {
        return $user->hasPermissionTo('delete platforms');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Platform  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete platforms');
    }

    /**
     * Determine whether the platform can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Platform  $model
     * @return mixed
     */
    public function restore(User $user, Platform $model)
    {
        return false;
    }

    /**
     * Determine whether the platform can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Platform  $model
     * @return mixed
     */
    public function forceDelete(User $user, Platform $model)
    {
        return false;
    }
}
