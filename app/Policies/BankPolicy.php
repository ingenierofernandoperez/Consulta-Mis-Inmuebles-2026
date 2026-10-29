<?php

namespace App\Policies;

use App\Models\Bank;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BankPolicy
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
        return $user->has_permission('index-bank');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Bank  $bank
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Bank $bank)
    {
        return $user->has_permission('view-bank');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-bank');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\Bank  $bank
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Bank $bank)
    {
        return $user->has_permission('update-bank');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Bank  $bank
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Bank $bank)
    {
        return $user->has_permission('delete-bank');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\Bank  $bank
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Bank $bank)
    {
        return $user->has_permission('restore-bank');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\Bank  $bank
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Bank $bank)
    {
        return $user->has_permission('forcedelete-bank');
    }

    public function print(User $user, Bank $bank)
    {
        return $user->has_permission('print-bank');
    }

    public function import(User $user, Bank $bank)
    {
        return $user->has_permission('import-bank');
    }

    public function export(User $user, Bank $bank)
    {
        return $user->has_permission('export-bank');
    }
}
