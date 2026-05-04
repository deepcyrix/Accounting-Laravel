<?php

namespace App\Policies;

use App\Models\Core\JournalEntry;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class JournalEntryPolicy
{

    use HandlesAuthorization;
    
    /**
     * Determine whether the module can view any models.
     *
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list journal-entries');
    }

    /**
     * Determine whether the module can view the model.
     *
     * @return mixed
     */
    public function view(User $user, JournalEntry $model)
    {
        return $user->hasPermissionTo('view journal-entries');
    }

    /**
     * Determine whether the module can create models.
     *
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create journal-entries');
    }

    /**
     * Determine whether the module can update the model.
     *
     * @return mixed
     */
    public function update(User $user, JournalEntry $model)
    {
        return $user->hasPermissionTo('update journal-entries');
    }

    /**
     * Determine whether the module can delete the model.
     *
     * @return mixed
     */
    public function delete(User $user, JournalEntry $model)
    {
        return $user->hasPermissionTo('delete journal-entries');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     *
     * @return mixed
     */
    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('delete journal-entries');
    }

    /**
     * Determine whether the module can restore the model.
     *
     * @return mixed
     */
    public function restore(User $user, JournalEntry $model)
    {
        return $user->hasPermissionTo('restore journal-entries');
    }

    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('restore journal-entries');
    }

    /**
     * Determine whether the module can permanently delete the model.
     *
     * @return mixed
     */
    public function forceDelete(User $user, JournalEntry $model)
    {
        return false;
    }

    public function approveAny(User $user)
    {
        return $user->hasPermissionTo('approver journal-entries');
    }

    public function approve(User $user)
    {
        return $user->hasPermissionTo('approver journal-entries');
    }

    public function review(User $user)
    {
        return $user->hasPermissionTo('review journal-entries');
    }
}
