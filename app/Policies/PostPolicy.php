<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PostPolicy
{
    use HandlesAuthorization;

    /**
     * Chi può vedere un post
     * - Pubblico se is_accepted = true
     * - Autore o Admin sempre
     */
    public function view(?User $user, Post $post): bool
    {
        if ($post->is_accepted) {
            return true;
        }

        return ($user?->id === $post->user_id)
            || ($user?->is_admin ?? false)
            || ($user?->is_revisor ?? false);
    }

    /**
     * Chi può creare post
     */
    public function create(User $user): bool
    {
        return ($user->is_writer ?? false) || ($user->is_admin ?? false);
    }

    /**
     * Chi può aggiornare il post
     */
    public function update(User $user, Post $post): bool
    {
        return (($user->is_writer ?? false) && $user->id === $post->user_id)
            || ($user->is_admin ?? false);
    }

    /**
     * Chi può eliminare il post
     */
    public function delete(User $user, Post $post): bool
    {
        return (($user->is_writer ?? false) && $user->id === $post->user_id)
            || ($user->is_admin ?? false);
    }
}
