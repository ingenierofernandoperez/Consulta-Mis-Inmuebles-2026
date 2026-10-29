<?php

namespace App\Policies;

use App\Models\IndustryAttribute;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class IndustryAttributePolicy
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
        return $user->has_permission('index-industryattribute');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\IndustryAttribute  $industryattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, IndustryAttribute $industryattribute)
    {
        return $user->has_permission('view-industryattribute');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-industryattribute');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\IndustryAttribute  $industryattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, IndustryAttribute $industryattribute)
    {
        return $user->has_permission('update-industryattribute');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\IndustryAttribute  $industryattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, IndustryAttribute $industryattribute)
    {
        return $user->has_permission('delete-industryattribute');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\IndustryAttribute  $industryattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, IndustryAttribute $industryattribute)
    {
        return $user->has_permission('restore-industryattribute');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\IndustryAttribute  $industryattribute
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, IndustryAttribute $industryattribute)
    {
        return $user->has_permission('forcedelete-industryattribute');
    }

    public function print(User $user, IndustryAttribute $industryattribute)
    {
        return $user->has_permission('print-industryattribute');
    }

    public function import(User $user, IndustryAttribute $industryattribute)
    {
        return $user->has_permission('import-industryattribute');
    }

    public function export(User $user, IndustryAttribute $industryattribute)
    {
        return $user->has_permission('export-industryattribute');
    }
}
