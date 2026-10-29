<?php

namespace App\Policies;

use App\Models\TypeComplex;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeComplexPolicy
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
        return $user->has_permission('index-typecomplex');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeComplex  $typecomplex
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeComplex $typecomplex)
    {
        return $user->has_permission('view-typecomplex');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typecomplex');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeComplex  $typecomplex
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeComplex $typecomplex)
    {
        return $user->has_permission('update-typecomplex');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeComplex  $typecomplex
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeComplex $typecomplex)
    {
        return $user->has_permission('delete-typecomplex');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeComplex  $typecomplex
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeComplex $typecomplex)
    {
        return $user->has_permission('restore-typecomplex');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeComplex  $typecomplex
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeComplex $typecomplex)
    {
        return $user->has_permission('forcedelete-typecomplex');
    }

    public function print(User $user, TypeComplex $typecomplex)
    {
        return $user->has_permission('print-typecomplex');
    }

    public function import(User $user, TypeComplex $typecomplex)
    {
        return $user->has_permission('import-typecomplex');
    }

    public function export(User $user, TypeComplex $typecomplex)
    {
        return $user->has_permission('export-typecomplex');
    }
}
