<?php

namespace App\Policies;
use App\Models\Index;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class IndexPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user, Index $index)
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Index  $index
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Index $index)
    {
        return true;
        //return $user->has_permission('view-index');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */

    public function index(User $user, Index $index)
    {
        return true;
        // return $user->has_permission('index-index');
    }

    public function create(User $user, Index $index)
    {
        return true;
        // return $user->has_permission('create-index');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Index  $index
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Index $index)
    {
        return false;
        // return $user->has_permission('update-index');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Index  $index
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Index $index)
    {
        return false;
        // return $user->has_permission('delete-index');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Index  $index
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Index $index)
    {
        return $user->has_permission('restore-index');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Index  $index
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Index $index)
    {
        return $user->has_permission('forcedelete-index');
    }

    public function print(User $user, Index $index)
    {
        return $user->has_permission('print-index');
    }

    public function import(User $user, Index $index)
    {
        return $user->has_permission('import-index');
    }

    public function export(User $user, Index $index)
    {
        return $user->has_permission('export-index');
    }
}
