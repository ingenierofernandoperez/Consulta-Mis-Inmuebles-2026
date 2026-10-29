<?php

namespace App\Policies;

use App\Models\TypeProduct;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeProductPolicy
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
        return false;
    }

    public function index(User $user)
    {
        return $user->has_permission('index-typeproduct');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeProduct  $typeproduct
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeProduct $typeproduct)
    {
        return $user->has_permission('view-typeproduct');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typeproduct');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeProduct  $typeproduct
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeProduct $typeproduct)
    {
        return $user->has_permission('update-typeproduct');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeProduct  $typeproduct
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeProduct $typeproduct)
    {
        return $user->has_permission('delete-typeproduct');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeProduct  $typeproduct
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeProduct $typeproduct)
    {
        return $user->has_permission('restore-typeproduct');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeProduct  $typeproduct
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeProduct $typeproduct)
    {
        return $user->has_permission('forcedelete-typeproduct');
    }

    public function print(User $user, TypeProduct $typeproduct)
    {
        return $user->has_permission('print-typeproduct');
    }

    public function import(User $user, TypeProduct $typeproduct)
    {
        return $user->has_permission('import-typeproduct');
    }

    public function export(User $user, TypeProduct $typeproduct)
    {
        return $user->has_permission('export-typeproduct');
    }
}
