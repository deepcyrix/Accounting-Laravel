<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Verb;
use Illuminate\Auth\Access\HandlesAuthorization;

class VerbPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the moduleVerb can view any models.
     *
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list moduleverbs');
    }

    /**
     * Determine whether the moduleVerb can view the model.
     *
     * @return mixed
     */
    public function view(User $user, Verb $model)
    {
        return $user->hasPermissionTo('view moduleverbs');
    }

    /**
     * Determine whether the moduleVerb can create models.
     *
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create moduleverbs');
    }

    /**
     * Determine whether the moduleVerb can update the model.
     *
     * @return mixed
     */
    public function update(User $user, Verb $model)
    {
        return $user->hasPermissionTo('update moduleverbs');
    }

    /**
     * Determine whether the moduleVerb can delete the model.
     *
     * @return mixed
     */
    public function delete(User $user, Verb $model)
    {
        return $user->hasPermissionTo('delete moduleverbs');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete moduleverbs');
    }

    /**
     * Determine whether the moduleVerb can restore the model.
     *
     * @return mixed
     */
    public function restore(User $user, Verb $model)
    {
        return false;
    }

    /**
     * Determine whether the moduleVerb can permanently delete the model.
     *
     * @return mixed
     */
    public function forceDelete(User $user, Verb $model)
    {
        return false;
    }
}
