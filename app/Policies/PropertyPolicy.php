<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PropertyPolicy
{
    use HandlesAuthorization;

    protected function isAdmin(User $user): bool
    {
        return $user->has_role(config('app.administrador_role'));
    }

    public function viewAny(User $user)
    {
        return $this->isAdmin($user) || $user->has_permission('view-any-property');
    }

    public function index(User $user)
    {
        return $this->isAdmin($user) || $user->has_permission('index-property');
    }

    public function view(User $user, Property $property)
    {
        return $this->isAdmin($user) || $user->has_permission('view-property');
    }

    public function create(User $user)
    {
        return $this->isAdmin($user) || $user->has_permission('create-property');
    }

    public function update(User $user, Property $property)
    {
        return $this->isAdmin($user) || $user->has_permission('update-property');
    }

    public function delete(User $user, Property $property)
    {
        return $this->isAdmin($user) || $user->has_permission('delete-property');
    }

    public function restore(User $user, Property $property)
    {
        return $this->isAdmin($user) || $user->has_permission('restore-property');
    }

    public function forceDelete(User $user, Property $property)
    {
        return $this->isAdmin($user) || $user->has_permission('force-delete-property');
    }

    public function print(User $user, Property $property)
    {
        return $this->isAdmin($user) || $user->has_permission('print-property');
    }

    public function import(User $user, Property $property)
    {
        return $this->isAdmin($user) || $user->has_permission('import-property');
    }

    public function export(User $user, Property $property)
    {
        return $this->isAdmin($user) || $user->has_permission('export-property');
    }
}
