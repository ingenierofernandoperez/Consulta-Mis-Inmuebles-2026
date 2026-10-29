<?php

namespace App\Policies;

use App\Models\TypeGlossary;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeGlossaryPolicy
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
        return $user->has_permission('index-typeglossary');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeGlossary  $typeglossary
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeGlossary $typeglossary)
    {
        return $user->has_permission('view-typeglossary');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typeglossary');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeGlossary  $typeglossary
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeGlossary $typeglossary)
    {
        return $user->has_permission('update-typeglossary');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeGlossary  $typeglossary
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeGlossary $typeglossary)
    {
        return $user->has_permission('delete-typeglossary');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeGlossary  $typeglossary
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeGlossary $typeglossary)
    {
        return $user->has_permission('restore-typeglossary');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeGlossary  $typeglossary
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeGlossary $typeglossary)
    {
        return $user->has_permission('forcedelete-typeglossary');
    }

    public function print(User $user, TypeGlossary $typeglossary)
    {
        return $user->has_permission('print-typeglossary');
    }

    public function import(User $user, TypeGlossary $typeglossary)
    {
        return $user->has_permission('import-typeglossary');
    }

    public function export(User $user, TypeGlossary $typeglossary)
    {
        return $user->has_permission('export-typeglossary');
    }
}
