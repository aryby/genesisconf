<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\HomeScreen;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class HomeScreenPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:HomeScreen');
    }

    public function view(AuthUser $authUser, HomeScreen $homeScreen): bool
    {
        return $authUser->can('View:HomeScreen');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:HomeScreen');
    }

    public function update(AuthUser $authUser, HomeScreen $homeScreen): bool
    {
        return $authUser->can('Update:HomeScreen');
    }

    public function delete(AuthUser $authUser, HomeScreen $homeScreen): bool
    {
        return $authUser->can('Delete:HomeScreen');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:HomeScreen');
    }

    public function restore(AuthUser $authUser, HomeScreen $homeScreen): bool
    {
        return $authUser->can('Restore:HomeScreen');
    }

    public function forceDelete(AuthUser $authUser, HomeScreen $homeScreen): bool
    {
        return $authUser->can('ForceDelete:HomeScreen');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:HomeScreen');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:HomeScreen');
    }

    public function replicate(AuthUser $authUser, HomeScreen $homeScreen): bool
    {
        return $authUser->can('Replicate:HomeScreen');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:HomeScreen');
    }
}
