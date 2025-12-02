<?php

namespace App\Policies;

use App\Models\Core\ChartAccount;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ChartAccountPolicy
{
    use HandlesAuthorization;
    
    /**
     * Determine whether the module can view any models.
     *
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list chart-of-accounts');
    }

    /**
     * Determine whether the module can view the model.
     *
     * @return mixed
     */
    public function view(User $user, ChartAccount $model)
    {
        return $user->hasPermissionTo('view chart-of-accounts');
    }

    /**
     * Determine whether the module can create models.
     *
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create chart-of-accounts');
    }

    /**
     * Determine whether the module can update the model.
     *
     * @return mixed
     */
    public function update(User $user, ChartAccount $model)
    {
        return $user->hasPermissionTo('update chart-of-accounts');
    }

    /**
     * Determine whether the module can delete the model.
     *
     * @return mixed
     */
    public function delete(User $user, ChartAccount $model)
    {
        return $user->hasPermissionTo('delete chart-of-accounts');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete chart-of-accounts');
    }

    /**
     * Determine whether the module can restore the model.
     *
     * @return mixed
     */
    public function restore(User $user, ChartAccount $model)
    {
        return $user->hasPermissionTo('restore chart-of-accounts');
    }

    /**
     * Determine whether the module can permanently delete the model.
     *
     * @return mixed
     */
    public function forceDelete(User $user, ChartAccount $model)
    {
        return false;
    }
}
