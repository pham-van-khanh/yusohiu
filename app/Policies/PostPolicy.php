<?php

namespace App\Policies;

use App\Enums\PostStatus;
use App\Enums\PostVisibility;
use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function view(?User $user, Post $post): bool
    {
        if ($user && $user->id === $post->user_id) {
            return true;
        }

        if ($post->status !== PostStatus::Published) {
            return false;
        }

        return $post->visibility === PostVisibility::Public;
    }
}
