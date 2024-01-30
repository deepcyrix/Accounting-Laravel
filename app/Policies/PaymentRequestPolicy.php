<?php

namespace App\Policies;

use App\Models\Outflows\PaymentRequest;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PaymentRequestPolicy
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
        return $user->hasPermissionTo('list payment-requests');
    }

    /**
     * Determine whether the module can view the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PaymentRequest  $model
     * @return mixed
     */
    public function view(User $user, PaymentRequest $model)
    {
        return $user->hasPermissionTo('view payment-requests');
    }

    /**
     * Determine whether the module can create models.
     *
     * @param  App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create payment-requests');
    }

    /**
     * Determine whether the module can update the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PaymentRequest  $model
     * @return mixed
     */
    public function update(User $user, PaymentRequest $model)
    {
        return $user->hasPermissionTo('update payment-requests');
    }

    /**
     * Determine whether the module can delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PaymentRequest  $model
     * @return mixed
     */
    public function delete(User $user, PaymentRequest $model)
    {
        return $user->hasPermissionTo('delete payment-requests');
    }

    /**
     * Determine whether the user can access the archives of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\OtherInflow  $model
     * @return mixed
     */
    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete payment-requests');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PaymentRequest  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-delete payment-requests');
    }

    /**
     * Determine whether the module can restore the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PaymentRequest  $model
     * @return mixed
     */
    public function restore(User $user, PaymentRequest $model)
    {
        return $user->hasPermissionTo('restore payment-requests');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PaymentRequest  $salesOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore payment-requests');
    }

    /**
     * Determine whether the module can permanently delete the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\PaymentRequest  $model
     * @return mixed
     */
    public function forceDelete(User $user, PaymentRequest $model)
    {
        return $user->hasPermissionTo('permanent-delete payment-requests');
    }

    public function forceDeleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-permanent-delete payment-requests');
    }
}
