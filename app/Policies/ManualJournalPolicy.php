<?php

namespace App\Policies;

use App\Models\Core\JournalEntry;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ManualJournalPolicy
{
    use HandlesAuthorization;
    
    
    /**
     * Determine whether the user can view any models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list manual-journals');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user)
    {
        return $user->hasPermissionTo('view manual-journals');
    }

    /**
     * Determine whether the module can create models.
     *
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create manual-journals');
    }

    /**
     * Determine whether the module can update the model.
     *
     * @return mixed
     */
    public function update(User $user, JournalEntry $model)
    {
        return $user->hasPermissionTo('update manual-journals');
    }

    /**
     * Determine whether the module can delete the model.
     *
     * @return mixed
     */
    public function delete(User $user, JournalEntry $model)
    {
        return $user->hasPermissionTo('delete manual-journals');
    }

    /**
     * Determine whether the module can restore the model.
     *
     * @return mixed
     */
    public function restore(User $user, JournalEntry $model)
    {
        return $user->hasPermissionTo('restore manual-journals');
    }


    public function export(User $user): bool
    {
        return $user->hasPermissionTo('export manual-journals');
    }
}
