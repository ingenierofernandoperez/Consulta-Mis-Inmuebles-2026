<?php

namespace App\Policies;

use App\Models\TypePeriod;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TypePeriodPolicy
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
        return $user->has_permission('index-typeperiod');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\TypePeriod  $typeperiod
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, TypePeriod $typeperiod)
    {
        return $user->has_permission('view-typeperiod');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-typeperiod');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypePeriod  $typeperiod
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, TypePeriod $typeperiod)
    {
        return $user->has_permission('update-typeperiod');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypePeriod  $typeperiod
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, TypePeriod $typeperiod)
    {
        return $user->has_permission('delete-typeperiod');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypePeriod  $typeperiod
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, TypePeriod $typeperiod)
    {
        return $user->has_permission('restore-typeperiod');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\TypePeriod  $typeperiod
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, TypePeriod $typeperiod)
    {
        return $user->has_permission('forcedelete-typeperiod');
    }

    public function print(User $user, TypePeriod $typeperiod)
    {
        return $user->has_permission('print-typeperiod');
    }

    public function import(User $user, TypePeriod $typeperiod)
    {
        return $user->has_permission('import-typeperiod');
    }

    public function export(User $user, TypePeriod $typeperiod)
    {
        return $user->has_permission('export-typeperiod');
    }
}
