<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccess('projects.view');
    }

    public function view(User $user, Project $project): bool
    {
        return $user->canAccess('projects.view');
    }

    public function create(User $user): bool
    {
        return $user->canAccess('projects.create');
    }

    public function update(User $user, Project $project): bool
    {
        return $user->canAccess('projects.edit');
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->canAccess('projects.delete');
    }
}
