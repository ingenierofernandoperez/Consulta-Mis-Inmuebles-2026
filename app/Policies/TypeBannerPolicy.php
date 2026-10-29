<?php

namespace App\Policies;

use App\Models\TypeBanner;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypeBannerPolicy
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
        return true;
        //return $user->has_permission('index-typebanner');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypeBanner  $typebanner
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypeBanner $typebanner)
    {
        return $user->has_permission('view-typebanner');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return true;
        //return $user->has_permission('create-typebanner');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeBanner  $typebanner
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypeBanner $typebanner)
    {
        return $user->has_permission('update-typebanner');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeBanner  $typebanner
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypeBanner $typebanner)
    {
        return $user->has_permission('delete-typebanner');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeBanner  $typebanner
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypeBanner $typebanner)
    {
        return $user->has_permission('restore-typebanner');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypeBanner  $typebanner
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypeBanner $typebanner)
    {
        return $user->has_permission('forcedelete-typebanner');
    }

    public function print(User $user, TypeBanner $typebanner)
    {
        return $user->has_permission('print-typebanner');
    }

    public function import(User $user, TypeBanner $typebanner)
    {
        return $user->has_permission('import-typebanner');
    }

    public function export(User $user, TypeBanner $typebanner)
    {
        return $user->has_permission('export-typebanner');
    }
}
