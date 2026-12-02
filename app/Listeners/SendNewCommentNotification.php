<?php

namespace App\Listeners;

use App\Events\CommentPosted;
use App\Models\User;
use App\Notifications\NewCommentNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendNewCommentNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(CommentPosted $event): void
    {
        $comment = $event->comment->loadMissing('commentable.user');
        $commentable = $comment->commentable;

        if (! $commentable || ! isset($commentable->user) || ! $commentable->user instanceof User) {
            return;
        }

        if ($commentable->user->id === $comment->user_id) {
            return;
        }

        $commentable->user->notify(new NewCommentNotification($comment));
    }
}
