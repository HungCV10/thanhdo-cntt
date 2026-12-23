<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() && $user->is_active;
    }

    public function view(User $user, Post $post): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Post $post): bool
    {
        return $this->viewAny($user) && ! $post->trashed();
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->viewAny($user) && $post->status === 'archived' && ! $post->trashed();
    }

    public function deleteAny(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function restore(User $user, Post $post): bool
    {
        return $this->viewAny($user) && $post->trashed();
    }

    public function restoreAny(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function forceDelete(User $user, Post $post): bool
    {
        return $this->viewAny($user) && $post->trashed() && $post->status === 'archived';
    }

    public function forceDeleteAny(User $user): bool
    {
        return $this->viewAny($user);
    }
}
