<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BirForm2307Policy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list bir-form-2307s');
    }

    public function export(User $user)
    {
        return $user->hasPermissionTo('export bir-form-2307s');
    }
}
