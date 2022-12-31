<?php

namespace App\Policies;

use App\Models\Perspective;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PerspectivePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the perspective can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list perspectives');
    }

    /**
     * Determine whether the perspective can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Perspective  $model
     * @return mixed
     */
    public function view(User $user, Perspective $model)
    {
        return $user->hasPermissionTo('view perspectives');
    }

    /**
     * Determine whether the perspective can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create perspectives');
    }

    /**
     * Determine whether the perspective can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Perspective  $model
     * @return mixed
     */
    public function update(User $user, Perspective $model)
    {
        return $user->hasPermissionTo('update perspectives');
    }

    /**
     * Determine whether the perspective can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Perspective  $model
     * @return mixed
     */
    public function delete(User $user, Perspective $model)
    {
        return $user->hasPermissionTo('delete perspectives');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Perspective  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete perspectives');
    }

    /**
     * Determine whether the perspective can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Perspective  $model
     * @return mixed
     */
    public function restore(User $user, Perspective $model)
    {
        return false;
    }

    /**
     * Determine whether the perspective can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Perspective  $model
     * @return mixed
     */
    public function forceDelete(User $user, Perspective $model)
    {
        return false;
    }
}
