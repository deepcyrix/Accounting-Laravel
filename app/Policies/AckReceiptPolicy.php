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
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list acknowledgment-receipts');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, AcknowledgementReceipt $acknowledgementReceipt)
    {
        return $user->hasPermissionTo('view acknowledgment-receipts');
    }

    /**
     * Determine whether the user can create models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create acknowledgment-receipts');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, AcknowledgementReceipt $acknowledgementReceipt)
    {
        return $user->hasPermissionTo('update acknowledgment-receipts');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, AcknowledgementReceipt $acknowledgementReceipt)
    {
        return $user->hasPermissionTo('delete acknowledgment-receipts');
    }

    /**
     * Determine whether the user can access the archives of the model.
     *
     * @return mixed
     */
    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete acknowledgment-receipts');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete acknowledgment-receipts');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, AcknowledgementReceipt $acknowledgementReceipt)
    {
        return $user->hasPermissionTo('restore acknowledgment-receipts');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore acknowledgment-receipts');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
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

    /**
     * Determine whether the user can receive the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function receive(User $user, AcknowledgementReceipt $acknowledgementReceipt)
    {
        return $user->hasPermissionTo('approver acknowledgment-receipts');
    }
}
