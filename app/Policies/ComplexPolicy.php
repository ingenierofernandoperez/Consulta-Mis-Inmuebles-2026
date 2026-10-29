<?php

namespace App\Policies;

use App\Models\Complex;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ComplexPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user, Complex $complex)
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Complex  $complex
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Complex $complex)
    {
        return $user->has_permission('view-complex');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */

    public function index(User $user)
    {
        return $user->has_permission('index-complex');
    }

    public function create(User $user)
    {
        return $user->has_permission('create-complex');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Complex  $complex
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Complex $complex)
    {
        return $user->has_permission('update-complex');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Complex  $complex
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Complex $complex)
    {
        return $user->has_permission('delete-complex');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Complex  $complex
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Complex $complex)
    {
        return $user->has_permission('restore-complex');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Complex  $complex
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Complex $complex)
    {
        return $user->has_permission('forcedelete-complex');
    }

    public function print(User $user, Complex $complex)
    {
        return $user->has_permission('print-complex');
    }

    public function import(User $user, Complex $complex)
    {
        return $user->has_permission('import-complex');
    }

    public function export(User $user, Complex $complex)
    {
        return $user->has_permission('export-complex');
    }
}
