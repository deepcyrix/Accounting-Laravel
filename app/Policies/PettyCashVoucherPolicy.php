<?php

namespace App\Policies;

use App\Models\Outflows\PettyCashVoucher;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PettyCashVoucherPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the module can view any models.
     *
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list petty-cash-vouchers');
    }

    /**
     * Determine whether the module can view the model.
     *
     * @return mixed
     */
    public function view(User $user, PettyCashVoucher $model)
    {
        return $user->hasPermissionTo('view petty-cash-vouchers');
    }

    /**
     * Determine whether the module can create models.
     *
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create petty-cash-vouchers');
    }

    /**
     * Determine whether the module can update the model.
     *
     * @return mixed
     */
    public function update(User $user, PettyCashVoucher $model)
    {
        return $user->hasPermissionTo('update petty-cash-vouchers');
    }

    /**
     * Determine whether the module can delete the model.
     *
     * @return mixed
     */
    public function delete(User $user, PettyCashVoucher $model)
    {
        return $user->hasPermissionTo('delete petty-cash-vouchers');
    }

    /**
     * Determine whether the user can access the archives of the model.
     *
     * @return mixed
     */
    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete petty-cash-vouchers');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete petty-cash-vouchers');
    }

    public function restore(User $user, PettyCashVoucher $model)
    {
        return $user->hasPermissionTo('restore petty-cash-vouchers');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore petty-cash-vouchers');
    }

    /**
     * Determine whether the module can permanently delete the model.
     *
     * @return mixed
     */
    public function forceDelete(User $user, PettyCashVoucher $model)
    {
        return $user->hasPermissionTo('permanent-delete petty-cash-vouchers');
    }

    public function forceDeleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-permanent-delete petty-cash-vouchers');
    }

    public function approve(User $user)
    {
        return $user->hasPermissionTo('approver petty-cash-vouchers');
    }

    public function review(User $user)
    {
        return $user->hasPermissionTo('review petty-cash-vouchers');
    }
}
