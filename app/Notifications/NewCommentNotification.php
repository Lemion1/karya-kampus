<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Comment $comment,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $this->comment->loadMissing(['user', 'commentable']);
        $commentable = $this->comment->commentable;

        return [
            'comment_id' => $this->comment->id,
            'commenter_name' => $this->comment->user->name,
            'excerpt' => mb_strimwidth($this->comment->body, 0, 80, '...'),
            'target_title' => $commentable->title ?? 'Karya Akademik',
            'url' => isset($commentable->slug)
                ? route('publications.show', $commentable->slug)
                : route('dashboard'),
        ];
    }
}
