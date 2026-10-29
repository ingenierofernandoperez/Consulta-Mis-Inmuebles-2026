<?php

namespace App\Policies;

use App\Models\Gender;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class GenderPolicy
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
        return $user->has_permission('index-gender');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Gender  $gender
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Gender $gender)
    {
        return $user->has_permission('view-gender');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-gender');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Gender  $gender
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Gender $gender)
    {
        return $user->has_permission('update-gender');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Gender  $gender
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Gender $gender)
    {
        return $user->has_permission('delete-gender');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\Gender  $gender
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Gender $gender)
    {
        return $user->has_permission('restore-gender');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Gender  $gender
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Gender $gender)
    {
        return $user->has_permission('forcedelete-gender');
    }

    public function print(User $user, Gender $gender)
    {
        return $user->has_permission('print-gender');
    }

    public function import(User $user, Gender $gender)
    {
        return $user->has_permission('import-gender');
    }

    public function export(User $user, Gender $gender)
    {
        return $user->has_permission('export-gender');
    }
}
