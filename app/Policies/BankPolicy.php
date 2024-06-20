<?php

namespace App\Policies;

use App\Models\Bank;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BankPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the moduleBank can view any models.
     *
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list banks');
    }

    /**
     * Determine whether the moduleBank can view the model.
     *
     * @return mixed
     */
    public function view(User $user, Bank $model)
    {
        return $user->hasPermissionTo('view banks');
    }

    /**
     * Determine whether the moduleBank can create models.
     *
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create banks');
    }

    /**
     * Determine whether the moduleBank can update the model.
     *
     * @return mixed
     */
    public function update(User $user, Bank $model)
    {
        return $user->hasPermissionTo('update banks');
    }

    /**
     * Determine whether the moduleBank can delete the model.
     *
     * @return mixed
     */
    public function delete(User $user, Bank $model)
    {
        return $user->hasPermissionTo('delete banks');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete banks');
    }

    /**
     * Determine whether the moduleBank can restore the model.
     *
     * @return mixed
     */
    public function restore(User $user, Bank $model)
    {
        return false;
    }

    /**
     * Determine whether the moduleBank can permanently delete the model.
     *
     * @return mixed
     */
    public function forceDelete(User $user, Bank $model)
    {
        return false;
    }
}
