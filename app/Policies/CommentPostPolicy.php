<?php

namespace App\Policies;

use App\Models\CommentPost;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CommentPostPolicy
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
        return $user->has_permission('index-commentpost');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\CommentPost  $commentpost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, CommentPost $commentpost)
    {
        return $user->has_permission('view-commentpost');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return $user->has_permission('create-commentpost');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\User  $user
     * @param  \App\CommentPost  $commentpost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, CommentPost $commentpost)
    {
        return $user->has_permission('update-commentpost');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\CommentPost  $commentpost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, CommentPost $commentpost)
    {
        return $user->has_permission('delete-commentpost');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\User  $user
     * @param  \App\CommentPost  $commentpost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, CommentPost $commentpost)
    {
        return $user->has_permission('restore-commentpost');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\User  $user
     * @param  \App\CommentPost  $commentpost
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, CommentPost $commentpost)
    {
        return $user->has_permission('forcedelete-commentpost');
    }

    public function print(User $user, CommentPost $commentpost)
    {
        return $user->has_permission('print-commentpost');
    }

    public function import(User $user, CommentPost $commentpost)
    {
        return $user->has_permission('import-commentpost');
    }

    public function export(User $user, CommentPost $commentpost)
    {
        return $user->has_permission('export-commentpost');
    }
}
