<?php

namespace App\Services;

use App\Enums\PublicationStatus;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicationService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, User $user): Publication
    {
        $coverPath = isset($data['cover']) && $data['cover'] instanceof UploadedFile
            ? $data['cover']->store('covers', 'public')
            : null;

        $documentPath = isset($data['document']) && $data['document'] instanceof UploadedFile
            ? $data['document']->store('documents', 'local')
            : null;

        $status = $data['status'] instanceof PublicationStatus
            ? $data['status']
            : PublicationStatus::from((string) $data['status']);

        $publication = $user->publications()->create([
            'title' => $data['title'],
            'slug' => $this->generateUniqueSlug((string) $data['title']),
            'body' => $data['body'],
            'category' => $data['category'],
            'status' => $status,
            'cover_path' => $coverPath,
            'document_path' => $documentPath,
            'published_at' => $status === PublicationStatus::Published ? now() : null,
        ]);

        if (! empty($data['topics']) && is_array($data['topics'])) {
            $publication->topics()->sync($data['topics']);
        }

        return $publication;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Publication $publication, array $data): Publication
    {
        $coverPath = $publication->cover_path;
        if (isset($data['cover']) && $data['cover'] instanceof UploadedFile) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $data['cover']->store('covers', 'public');
        }

        $documentPath = $publication->document_path;
        if (isset($data['document']) && $data['document'] instanceof UploadedFile) {
            if ($documentPath) {
                Storage::disk('local')->delete($documentPath);
            }
            $documentPath = $data['document']->store('documents', 'local');
        }

        $status = $data['status'] instanceof PublicationStatus
            ? $data['status']
            : PublicationStatus::from((string) $data['status']);

        $slug = $publication->title !== ucfirst(trim((string) $data['title']))
            ? $this->generateUniqueSlug((string) $data['title'], $publication->id)
            : $publication->slug;

        $publication->update([
            'title' => $data['title'],
            'slug' => $slug,
            'body' => $data['body'],
            'category' => $data['category'],
            'status' => $status,
            'cover_path' => $coverPath,
            'document_path' => $documentPath,
            'published_at' => $status === PublicationStatus::Published
                ? ($publication->published_at ?? now())
                : null,
        ]);

        $publication->topics()->sync(is_array($data['topics'] ?? null) ? $data['topics'] : []);

        return $publication;
    }

    public function delete(Publication $publication): void
    {
        $publication->delete();
    }

    public function restore(int $id): Publication
    {
        $publication = Publication::onlyTrashed()->findOrFail($id);
        $publication->restore();

        return $publication;
    }

    public function forceDelete(int $id): void
    {
        $publication = Publication::onlyTrashed()->findOrFail($id);

        if ($publication->cover_path) {
            Storage::disk('public')->delete($publication->cover_path);
        }

        if ($publication->document_path) {
            Storage::disk('local')->delete($publication->document_path);
        }

        $publication->forceDelete();
    }

    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'karya';
        $slug = $base;
        $counter = 1;

        while (
            Publication::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
