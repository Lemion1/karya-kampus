<?php

namespace Tests\Feature;

use App\Events\CommentPosted;
use App\Events\PublicationPublished;
use App\Models\ActivityLog;
use App\Models\Comment;
use App\Models\Publication;
use App\Models\User;
use App\Notifications\NewCommentNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EcosystemFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_comment_posted_event_sends_queued_database_notification_and_can_be_marked_read(): void
    {
        $author = User::factory()->create();
        $commenter = User::factory()->create();
        $publication = Publication::factory()->published()->create(['user_id' => $author->id]);

        $comment = Comment::factory()->create([
            'user_id' => $commenter->id,
            'commentable_type' => Publication::class,
            'commentable_id' => $publication->id,
            'body' => 'Komentar bagus sekali!',
        ]);

        CommentPosted::dispatch($comment);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $author->id,
            'type' => NewCommentNotification::class,
        ]);

        $this->assertCount(1, $author->fresh()->unreadNotifications);

        $this->actingAs($author)
            ->postJson('/notifications/read-all')
            ->assertOk();

        $this->assertCount(0, $author->fresh()->unreadNotifications);
    }

    public function test_new_comment_notification_uses_database_channel(): void
    {
        Notification::fake();

        $author = User::factory()->create();
        $commenter = User::factory()->create();
        $publication = Publication::factory()->published()->create(['user_id' => $author->id]);
        $comment = Comment::factory()->create([
            'user_id' => $commenter->id,
            'commentable_type' => Publication::class,
            'commentable_id' => $publication->id,
        ]);

        CommentPosted::dispatch($comment);

        Notification::assertSentTo($author, NewCommentNotification::class);
    }

    public function test_publication_published_event_awards_points_to_author(): void
    {
        $author = User::factory()->create(['points' => 50]);
        $publication = Publication::factory()->published()->create(['user_id' => $author->id]);

        PublicationPublished::dispatch($publication);

        $this->assertSame(60, $author->fresh()->points);
    }

    public function test_prune_old_activity_logs_command_deletes_only_expired_logs(): void
    {
        ActivityLog::query()->create([
            'method' => 'GET',
            'path' => '/old',
            'status_code' => 200,
            'duration_ms' => 10,
            'created_at' => now()->subDays(45),
        ]);

        ActivityLog::query()->create([
            'method' => 'GET',
            'path' => '/recent',
            'status_code' => 200,
            'duration_ms' => 10,
            'created_at' => now()->subDays(5),
        ]);

        $this->artisan('logs:prune', ['--days' => 30])
            ->assertSuccessful();

        $this->assertDatabaseMissing('activity_logs', ['path' => '/old']);
        $this->assertDatabaseHas('activity_logs', ['path' => '/recent']);
    }

    public function test_markdown_safe_renderer_strips_xss_scripts_and_unsafe_links(): void
    {
        $publication = Publication::factory()->published()->create([
            'body' => "## Materi Aman\n\n<script>alert('xss')</script>\n\n[Bahaya](javascript:alert(1))",
        ]);

        $response = $this->get('/publications/'.$publication->slug);

        $response->assertOk();
        $response->assertSee('<h2>Materi Aman</h2>', false);
        $response->assertDontSee('<script>alert', false);
        $response->assertDontSee('javascript:alert', false);
    }
}
