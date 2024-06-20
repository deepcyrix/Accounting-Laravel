<?php

namespace App\Policies;

use App\Models\Inflows\ProductItem;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductItemPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('list product-items');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ProductItem $productItem)
    {
        return $user->hasPermissionTo('view product-items');
    }

    /**
     * Determine whether the user can create models.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create product-items');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ProductItem $productItem)
    {
        return $user->hasPermissionTo('update product-items');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ProductItem $productItem)
    {
        return $user->hasPermissionTo('delete product-items');
    }

    public function deleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-delete product-items');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ProductItem $productItem)
    {
        return $user->hasPermissionTo('restore product-items');
    }

    public function restoreAny(User $user)
    {
        return $user->hasPermissionTo('batch-restore product-items');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ProductItem $productItem)
    {
        return $user->hasPermissionTo('permanent-delete product-items');
    }

    public function forceDeleteAny(User $user)
    {
        return $user->hasPermissionTo('batch-permanent-delete product-items');
    }
}
