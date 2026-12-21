<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ServicePolicy
{
    use HandlesAuthorization;

    public function before(User $user, $ability)
    {
        if (method_exists($user, 'is_admin') && $user->is_admin()) {
            return true;
        }
    }

    public function viewAny(User $user, ?Service $service = null)
    {
        return $user->has_permission('viewAny-service') || $user->has_permission('index-service');
    }

    public function view(User $user, ?Service $service = null)
    {
        return $user->has_permission('view-service') || $user->has_permission('index-service');
    }

    public function index(User $user)
    {
        return $user->has_permission('index-service');
    }

    public function create(User $user)
    {
        return $user->has_permission('create-service');
    }

    public function update(User $user, ?Service $service = null)
    {
        return $user->has_permission('update-service');
    }

    public function delete(User $user, ?Service $service = null)
    {
        return $user->has_permission('delete-service');
    }

    public function restore(User $user, ?Service $service = null)
    {
        return $user->has_permission('restore-service') || $user->has_permission('update-service');
    }

    public function forceDelete(User $user, ?Service $service = null)
    {
        return $user->has_permission('forcedelete-service');
    }

    public function print(User $user, ?Service $service = null)
    {
        return $user->has_permission('print-service') || $user->has_permission('index-service');
    }

    public function import(User $user)
    {
        return $user->has_permission('import-service');
    }

    public function export(User $user)
    {
        return $user->has_permission('export-service');
    }
}
