<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudyEventRequest;
use App\Http\Requests\UpdateStudyEventRequest;
use App\Models\StudyEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

#[Middleware('auth', except: ['index', 'show'])]
class StudyEventController extends Controller
{
    public function index(Request $request): View
    {
        $events = StudyEvent::query()
            ->when($request->filled('q'), function ($query) use ($request): void {
                $q = $request->string('q')->trim()->toString();
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%");
            })
            ->with('user')
            ->orderBy('event_date')
            ->paginate(10)
            ->withQueryString();

        return view('events.index', [
            'events' => $events,
        ]);
    }

    public function create(Request $request): View
    {
        abort_if($request->user()?->cannot('create', StudyEvent::class), 403, 'Hanya dosen atau admin yang dapat membuat agenda resmi kampus.');

        return view('events.create');
    }

    public function store(StoreStudyEventRequest $request): RedirectResponse
    {
        abort_if($request->user()?->cannot('create', StudyEvent::class), 403, 'Hanya dosen atau admin yang dapat membuat agenda resmi kampus.');

        /** @var \App\Models\User $user */
        $user = $request->user();
        $validated = $request->validated();

        $posterPath = $request->hasFile('poster')
            ? $request->file('poster')->store('posters', 'public')
            : null;

        $event = $user->studyEvents()->create([
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug((string) $validated['title']),
            'description' => $validated['description'],
            'location' => $validated['location'],
            'event_date' => $validated['event_date'],
            'registration_url' => $validated['registration_url'] ?? null,
            'poster_path' => $posterPath,
        ]);

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Agenda kampus berhasil dibuat.');
    }

    public function show(StudyEvent $event): View
    {
        $event->load(['user', 'comments.user']);

        return view('events.show', [
            'event' => $event,
        ]);
    }

    public function edit(Request $request, StudyEvent $event): View
    {
        abort_if($request->user()?->cannot('update', $event), 403, 'Anda tidak memiliki izin mengubah agenda ini.');

        return view('events.edit', [
            'event' => $event,
        ]);
    }

    public function update(UpdateStudyEventRequest $request, StudyEvent $event): RedirectResponse
    {
        abort_if($request->user()?->cannot('update', $event), 403, 'Anda tidak memiliki izin mengubah agenda ini.');

        $validated = $request->validated();
        $posterPath = $event->poster_path;

        if ($request->hasFile('poster')) {
            if ($posterPath) {
                Storage::disk('public')->delete($posterPath);
            }
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        $event->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'event_date' => $validated['event_date'],
            'registration_url' => $validated['registration_url'] ?? null,
            'poster_path' => $posterPath,
        ]);

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Agenda kampus berhasil diperbarui.');
    }

    public function destroy(Request $request, StudyEvent $event): RedirectResponse
    {
        abort_if($request->user()?->cannot('delete', $event), 403, 'Anda tidak memiliki izin menghapus agenda ini.');

        if ($event->poster_path) {
            Storage::disk('public')->delete($event->poster_path);
        }

        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('status', 'Agenda kampus berhasil dihapus.');
    }

    protected function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'agenda';
        $slug = $base;
        $counter = 1;

        while (StudyEvent::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
