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
    public function index(User $user)
    {
        return $user->is_admin() || $user->has_permission('index-speciality');
    }

    public function view(User $user, Speciality $speciality)
    {
        return $user->is_admin() || $user->has_permission('view-speciality');
    }

    public function create(User $user)
    {
        return $user->is_admin() || $user->has_permission('create-speciality');
    }

    public function update(User $user, Speciality $speciality)
    {
        return $user->is_admin() || $user->has_permission('update-speciality');
    }

    public function delete(User $user, Speciality $speciality)
    {
        return $user->is_admin() || $user->has_permission('delete-speciality');
    }

    public function restore(User $user, Speciality $speciality = null)
    {
        return $user->is_admin() || $user->has_permission('restore-speciality');
    }

    public function forceDelete(User $user, Speciality $speciality)
    {
        return $user->is_admin() || $user->has_permission('forcedelete-speciality');
    }

    public function print(User $user, Speciality $speciality = null)
    {
        return $user->is_admin() || $user->has_permission('print-speciality');
    }

    public function import(User $user, Speciality $speciality = null)
    {
        return $user->is_admin() || $user->has_permission('import-speciality');
    }

    public function export(User $user, Speciality $speciality = null)
    {
        return $user->is_admin() || $user->has_permission('export-speciality');
    }
}
