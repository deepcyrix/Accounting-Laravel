<?php

namespace App\Policies;

use App\Models\Outflows\PettyPettyCashVoucher;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PettyPettyCashVoucherPolicy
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
        return $user->hasPermissionTo('list pettycashvouchers');
    }

    /**
     * Determine whether the module can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PettyCashVoucher  $model
     * @return mixed
     */
    public function view(User $user, PettyCashVoucher $model)
    {
        return $user->hasPermissionTo('view pettycashvouchers');
    }

    /**
     * Determine whether the module can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create pettycashvouchers');
    }

    /**
     * Determine whether the module can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PettyCashVoucher  $model
     * @return mixed
     */
    public function update(User $user, PettyCashVoucher $model)
    {
        return $user->hasPermissionTo('update pettycashvouchers');
    }

    /**
     * Determine whether the module can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PettyCashVoucher  $model
     * @return mixed
     */
    public function delete(User $user, PettyCashVoucher $model)
    {
        return $user->hasPermissionTo('delete pettycashvouchers');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PettyCashVoucher  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete pettycashvouchers');
    }

    /**
     * Determine whether the module can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PettyCashVoucher  $model
     * @return mixed
     */
    public function restore(User $user, PettyCashVoucher $model)
    {
        return false;
    }

    /**
     * Determine whether the module can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PettyCashVoucher  $model
     * @return mixed
     */
    public function forceDelete(User $user, PettyCashVoucher $model)
    {
        return false;
    }
}
