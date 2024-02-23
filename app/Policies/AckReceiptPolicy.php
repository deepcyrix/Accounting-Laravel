<?php

namespace App\Policies;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AckReceiptPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list acknowledgment-receipts');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AcknowledgementReceipt  $acknowledgementReceipt
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, AcknowledgementReceipt $acknowledgementReceipt)
    {
        return $user->hasPermissionTo('view acknowledgment-receipts');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create acknowledgment-receipts');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AcknowledgementReceipt  $acknowledgementReceipt
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, AcknowledgementReceipt $acknowledgementReceipt)
    {
        return $user->hasPermissionTo('update acknowledgment-receipts');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AcknowledgementReceipt  $acknowledgementReceipt
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, AcknowledgementReceipt $acknowledgementReceipt)
    {
        return $user->hasPermissionTo('delete acknowledgment-receipts');
    }

    /**
     * Determine whether the user can access the archives of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\CashAdvance  $model
     * @return mixed
     */
    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete acknowledgment-receipts');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\CashAdvance  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-delete acknowledgment-receipts');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AcknowledgementReceipt  $acknowledgementReceipt
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, AcknowledgementReceipt $acknowledgementReceipt)
    {
        return $user->hasPermissionTo('restore acknowledgment-receipts');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesOrder  $salesOrder
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore acknowledgment-receipts');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AcknowledgementReceipt  $acknowledgementReceipt
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, AcknowledgementReceipt $acknowledgementReceipt)
    {
        return $user->hasPermissionTo('permanent-delete acknowledgment-receipts');
    }

    public function forceDeleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-permanent-delete acknowledgment-receipts');
    }
}
