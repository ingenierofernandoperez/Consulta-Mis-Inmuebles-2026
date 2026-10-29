<?php

namespace App\Policies;

use App\Models\TypeAgency;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeAgencyPolicy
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
        return $user->has_permission('index-typeagency');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeAgency  $typeagency
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeAgency $typeagency)
    {
        return $user->has_permission('view-typeagency');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typeagency');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeAgency  $typeagency
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeAgency $typeagency)
    {
        return $user->has_permission('update-typeagency');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeAgency  $typeagency
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeAgency $typeagency)
    {
        return $user->has_permission('delete-typeagency');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeAgency  $typeagency
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeAgency $typeagency)
    {
        return $user->has_permission('restore-typeagency');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeAgency  $typeagency
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeAgency $typeagency)
    {
        return $user->has_permission('forcedelete-typeagency');
    }

    public function print(User $user, TypeAgency $typeagency)
    {
        return $user->has_permission('print-typeagency');
    }

    public function import(User $user, TypeAgency $typeagency)
    {
        return $user->has_permission('import-typeagency');
    }

    public function export(User $user, TypeAgency $typeagency)
    {
        return $user->has_permission('export-typeagency');
    }
}
