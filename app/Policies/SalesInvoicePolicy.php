<?php

namespace App\Policies;

use App\Models\Inflows\Invoice;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SalesInvoicePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list sales-invoices');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Invoice $invoice)
    {
        return $user->hasPermissionTo('view sales-invoices') && $invoice->category === 'sales';
    }

    /**
     * Determine whether the user can create models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create sales-invoices');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Invoice $invoice)
    {
        return $user->hasPermissionTo('update sales-invoices') && $invoice->category === 'sales';
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Invoice $invoice)
    {
        return $user->hasPermissionTo('delete sales-invoices') && $invoice->category === 'sales';
    }

    /**
     * Determine whether the user can access the archives of the model.
     *
     * @return mixed
     */
    public function archive(User $user)
    {
        return $user->hasPermissionTo('delete sales-invoices');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete sales-invoices');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Invoice $invoice)
    {
        return $user->hasPermissionTo('restore sales-invoices') && $invoice->category === 'sales';
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore sales-invoices');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Invoice $invoice)
    {
        return $user->hasPermissionTo('permanent-delete sales-invoices') && $invoice->category === 'sales';
    }

    public function forceDeleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-permanent-delete sales-invoices');
    }

    public function approve(User $user)
    {
        return $user->hasPermissionTo('approver sales-invoices');
    }

    public function review(User $user)
    {
        return $user->hasPermissionTo('review sales-invoices');
    }
}
