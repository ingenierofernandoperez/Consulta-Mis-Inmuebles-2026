<?php

namespace App\Policies;

use App\Models\Speciality;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SpecialityPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user, Speciality $speciality)
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Speciality  $specialiaty
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Speciality $specialiaty)
    {
        return $user->has_permission('view-speciality');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_role(config('app.administrador_role'));
        //return $user->has_permission('create-speciality');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Speciality  $specialiaty
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Speciality $specialiaty)
    {
        return $user->has_role(config('app.administrador_role'));
        //return $user->has_permission('create-speciality');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Speciality  $specialiaty
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Speciality $specialiaty)
    {
        return $user->has_permission('delete-speciality');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Speciality  $specialiaty
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Speciality $specialiaty)
    {
        return $user->has_permission('restore-speciality');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Speciality  $specialiaty
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Speciality $specialiaty)
    {
        return $user->has_permission('forcedelete-speciality');
    }

    public function print(User $user, Speciality $speciality)
    {
        return $user->has_permission('print-speciality');
    }

    public function import(User $user, Speciality $speciality)
    {
        return $user->has_permission('import-speciality');
    }

    public function export(User $user, Speciality $speciality)
    {
        return $user->has_permission('export-speciality');
    }
}
