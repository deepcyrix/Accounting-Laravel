<?php

namespace App\Policies;

use App\Models\Outflows\TelexVoucher;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TelexVoucherPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the module can view any models.
     *
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list telex-vouchers');
    }

    /**
     * Determine whether the module can view the model.
     *
     * @return mixed
     */
    public function view(User $user, TelexVoucher $model)
    {
        return $user->hasPermissionTo('view telex-vouchers');
    }

    /**
     * Determine whether the module can create models.
     *
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create telex-vouchers');
    }

    /**
     * Determine whether the module can update the model.
     *
     * @return mixed
     */
    public function update(User $user, TelexVoucher $model)
    {
        return $user->hasPermissionTo('update telex-vouchers');
    }

    /**
     * Determine whether the module can delete the model.
     *
     * @return mixed
     */
    public function delete(User $user, TelexVoucher $model)
    {
        return $user->hasPermissionTo('delete telex-vouchers');
    }

    /**
     * Determine whether the user can access the archives of the model.
     *
     * @return mixed
     */
    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete telex-vouchers');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete telex-vouchers');
    }

    public function restore(User $user, TelexVoucher $model)
    {
        return $user->hasPermissionTo('restore telex-vouchers');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore telex-vouchers');
    }

    /**
     * Determine whether the module can permanently delete the model.
     *
     * @return mixed
     */
    public function forceDelete(User $user, TelexVoucher $model)
    {
        return $user->hasPermissionTo('permanent-delete telex-vouchers');
    }

    public function forceDeleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-permanent-delete telex-vouchers');
    }

    public function approve(User $user)
    {
        return $user->hasPermissionTo('approver telex-vouchers');
    }

    public function review(User $user)
    {
        return $user->hasPermissionTo('review telex-vouchers');
    }
}
