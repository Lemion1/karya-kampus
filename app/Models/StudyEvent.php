<?php

namespace App\Models;

use App\Policies\StudyEventPolicy;
use Database\Factories\StudyEventFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $slug
 * @property string $description
 * @property string $location
 * @property Carbon $event_date
 * @property string|null $registration_url
 * @property string|null $poster_path
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[UsePolicy(StudyEventPolicy::class)]
class StudyEvent extends Model
{
    /** @use HasFactory<StudyEventFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'location',
        'event_date',
        'registration_url',
        'poster_path',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return MorphMany<Comment, $this>
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
