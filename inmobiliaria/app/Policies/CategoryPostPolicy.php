<?php

namespace App\Policies;

use App\Models\CategoryPost;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryPostPolicy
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
        return $user->has_permission('index-categorypost');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CategoryPost  $categorypost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, CategoryPost $categorypost)
    {
        return $user->has_permission('view-categorypost');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-categorypost');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\CategoryPost  $categorypost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, CategoryPost $categorypost)
    {
        return $user->has_permission('update-categorypost');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\CategoryPost  $categorypost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, CategoryPost $categorypost)
    {
        return $user->has_permission('delete-categorypost');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\CategoryPost  $categorypost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, CategoryPost $categorypost)
    {
        return $user->has_permission('restore-categorypost');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\CategoryPost  $categorypost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, CategoryPost $categorypost)
    {
        return $user->has_permission('forcedelete-categorypost');
    }

    public function print(User $user, CategoryPost $categorypost)
    {
        return $user->has_permission('print-categorypost');
    }

    public function import(User $user, CategoryPost $categorypost)
    {
        return $user->has_permission('import-categorypost');
    }

    public function export(User $user, CategoryPost $categorypost)
    {
        return $user->has_permission('export-categorypost');
    }
}
