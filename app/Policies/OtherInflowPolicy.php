<?php

namespace App\Policies;

use App\Models\Inflows\OtherInflow;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OtherInflowPolicy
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
        return $user->hasPermissionTo('list other-inflows');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\OtherInflow  $otherInflow
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, OtherInflow $otherInflow)
    {
        return $user->hasPermissionTo('view other-inflows');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create other-inflows');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\OtherInflow  $otherInflow
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, OtherInflow $otherInflow)
    {
        return $user->hasPermissionTo('update other-inflows');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\OtherInflow  $otherInflow
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, OtherInflow $otherInflow)
    {
        return $user->hasPermissionTo('delete other-inflows');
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
        return $user->hasPermissionTo('delete other-inflows');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @param  App\Models\User  $user
     * @param  App\Models\OtherInflow  $model
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-delete other-inflows');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\OtherInflow  $otherInflow
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, OtherInflow $otherInflow)
    {
        return $user->hasPermissionTo('restore other-inflows');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\OtherInflow  $otherinflow
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore other-inflows');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\OtherInflow  $otherInflow
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, OtherInflow $otherInflow)
    {
        return $user->hasPermissionTo('permanent-delete other-inflows');
    }

    public function forceDeleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-permanent-delete other-inflows');
    }
}
