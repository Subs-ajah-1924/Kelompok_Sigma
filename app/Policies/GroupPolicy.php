<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\Task;
use App\Models\User;

class GroupPolicy
{
    public function view(User $user, Group $group): bool
    {
        return $group->members()->whereKey($user->id)->exists();
    }

    public function update(User $user, Group $group): bool
    {
        return $group->owner_id === $user->id;
    }

    public function delete(User $user, Group $group): bool
    {
        return $group->owner_id === $user->id;
    }

    public function removeMember(User $user, Group $group): bool
    {
        return $group->owner_id === $user->id;
    }

    public function createTask(User $user, Group $group): bool
    {
        return $group->members()->whereKey($user->id)->exists();
    }

    public function viewTask(User $user, Group $group, Task $task): bool
    {
        return $this->view($user, $group) && $group->tasks()->whereKey($task->id)->exists();
    }

    public function updateTask(User $user, Group $group, Task $task): bool
    {
        return $this->viewTask($user, $group, $task);
    }

    public function deleteTask(User $user, Group $group): bool
    {
        return $group->owner_id === $user->id;
    }

    public function message(User $user, Group $group): bool
    {
        return $group->members()->whereKey($user->id)->exists();
    }
}
