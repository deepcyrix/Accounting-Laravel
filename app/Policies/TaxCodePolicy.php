<?php

namespace App\Policies;

use App\Models\TaxCode;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaxCodePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the moduleTaxCode can view any models.
     *
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list taxcodes');
    }

    /**
     * Determine whether the moduleTaxCode can view the model.
     *
     * @return mixed
     */
    public function view(User $user, TaxCode $model)
    {
        return $user->hasPermissionTo('view taxcodes');
    }

    /**
     * Determine whether the moduleTaxCode can create models.
     *
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create taxcodes');
    }

    /**
     * Determine whether the moduleTaxCode can update the model.
     *
     * @return mixed
     */
    public function update(User $user, TaxCode $model)
    {
        return $user->hasPermissionTo('update taxcodes');
    }

    /**
     * Determine whether the moduleTaxCode can delete the model.
     *
     * @return mixed
     */
    public function delete(User $user, TaxCode $model)
    {
        return $user->hasPermissionTo('delete taxcodes');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete taxcodes');
    }

    /**
     * Determine whether the moduleTaxCode can restore the model.
     *
     * @return mixed
     */
    public function restore(User $user, TaxCode $model)
    {
        return false;
    }

    /**
     * Determine whether the moduleTaxCode can permanently delete the model.
     *
     * @return mixed
     */
    public function forceDelete(User $user, TaxCode $model)
    {
        return false;
    }
}
