<?php

namespace App\Policies;

use App\Models\Approver;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ApproverPolicy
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
        return $user->hasPermissionTo('list approvers');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Approver  $approver
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Approver $approver)
    {
        return $user->hasPermissionTo('view approvers');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create approvers');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Approver  $approver
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Approver $approver)
    {
        return $user->hasPermissionTo('update approvers');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Approver  $approver
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Approver $approver)
    {
        return $user->hasPermissionTo('delete approvers');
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
        return $user->hasPermissionTo('delete approvers');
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
        return $user->hasPermissionTo('batch-delete approvers');
    }
}
