<?php

namespace App\Policies;

use App\Models\Condition;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ConditionPolicy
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
        return $user->has_permission('index-condition');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Condition  $condition
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Condition $condition)
    {
        return $user->has_permission('view-condition');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-condition');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Condition  $condition
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Condition $condition)
    {
        return $user->has_permission('update-condition');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Condition  $condition
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Condition $condition)
    {
        return $user->has_permission('delete-condition');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\Condition  $condition
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Condition $condition)
    {
        return $user->has_permission('restore-condition');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Condition  $condition
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Condition $condition)
    {
        return $user->has_permission('forcedelete-condition');
    }

    public function print(User $user, Condition $condition)
    {
        return $user->has_permission('print-condition');
    }

    public function import(User $user, Condition $condition)
    {
        return $user->has_permission('import-condition');
    }

    public function export(User $user, Condition $condition)
    {
        return $user->has_permission('export-condition');
    }
}
