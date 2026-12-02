<?php

namespace App\Http\Controllers;

use App\Models\StudyEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\View\View;

#[Middleware('auth')]
class StudyEventController extends Controller
{
    public function index(): View
    {
        $events = StudyEvent::query()
            ->with('user')
            ->orderBy('event_date')
            ->paginate(9);

        return view('events.index', [
            'events' => $events,
        ]);
    }

    public function create(): View
    {
        return view('events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()->route('events.index');
    }

    public function show(StudyEvent $event): View
    {
        $event->load(['user', 'comments.user']);

        return view('events.show', [
            'event' => $event,
        ]);
    }

    public function edit(StudyEvent $event): View
    {
        return view('events.edit', [
            'event' => $event,
        ]);
    }

    public function update(Request $request, StudyEvent $event): RedirectResponse
    {
        return redirect()->route('events.show', $event);
    }

    public function destroy(StudyEvent $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('events.index')->with('status', 'Agenda berhasil dihapus.');
    }
}
