<?php

namespace App\Policies;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrganizationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the organization can view any models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list organizations');
    }

    /**
     * Determine whether the organization can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Organization  $model
     * @return mixed
     */
    public function view(User $user, Organization $model)
    {
        return $user->hasPermissionTo('view organizations');
    }

    /**
     * Determine whether the organization can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create organizations');
    }

    /**
     * Determine whether the organization can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Organization  $model
     * @return mixed
     */
    public function update(User $user, Organization $model)
    {
        return $user->hasPermissionTo('update organizations');
    }

    /**
     * Determine whether the organization can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Organization  $model
     * @return mixed
     */
    public function delete(User $user, Organization $model)
    {
        return $user->hasPermissionTo('delete organizations');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Organization  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete organizations');
    }

    /**
     * Determine whether the organization can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Organization  $model
     * @return mixed
     */
    public function restore(User $user, Organization $model)
    {
        return false;
    }

    /**
     * Determine whether the organization can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\Organization  $model
     * @return mixed
     */
    public function forceDelete(User $user, Organization $model)
    {
        return false;
    }
}
