<?php

namespace App\Policies;

use App\Models\TypeCompany;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeCompanyPolicy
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
        return $user->has_permission('index-typecompany');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeCompany  $typecompany
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeCompany $typecompany)
    {
        return $user->has_permission('view-typecompany');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typecompany');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeCompany  $typecompany
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeCompany $typecompany)
    {
        return $user->has_permission('update-typecompany');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeCompany  $typecompany
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeCompany $typecompany)
    {
        return $user->has_permission('delete-typecompany');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeCompany  $typecompany
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeCompany $typecompany)
    {
        return $user->has_permission('restore-typecompany');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeCompany  $typecompany
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeCompany $typecompany)
    {
        return $user->has_permission('forcedelete-typecompany');
    }

    public function print(User $user, TypeCompany $typecompany)
    {
        return $user->has_permission('print-typecompany');
    }

    public function import(User $user, TypeCompany $typecompany)
    {
        return $user->has_permission('import-typecompany');
    }

    public function export(User $user, TypeCompany $typecompany)
    {
        return $user->has_permission('export-typecompany');
    }
}
