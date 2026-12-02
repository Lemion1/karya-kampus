<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $user->load(['faculty', 'profile.studyProgram']);

        return view('profile.show', [
            'user' => $user,
            'profile' => $user->profile ?? $user->profile()->create(),
        ]);
    }

    public function edit(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $user->load(['faculty', 'profile.studyProgram']);

        return view('profile.edit', [
            'user' => $user,
            'profile' => $user->profile ?? $user->profile()->create(),
            'faculties' => Faculty::query()
                ->with(['studyPrograms' => fn ($q) => $q->orderBy('degree')->orderBy('name')])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'faculty_id' => ['nullable', 'exists:faculties,id'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'prodi' => ['nullable', 'string', 'max:120'],
            'angkatan' => ['nullable', 'integer', 'min:1990', 'max:2035'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $avatarPath = $user->avatar_path;

        if ($request->hasFile('avatar')) {
            if ($avatarPath) {
                Storage::disk('public')->delete($avatarPath);
            }

            $file = $request->file('avatar');
            $ext = $file->getClientOriginalExtension() ?: 'png';
            $avatarPath = $file->storeAs('avatars', $user->id.'.'.$ext, 'public');
        }

        $studyProgram = ! empty($validated['study_program_id'])
            ? StudyProgram::query()->find($validated['study_program_id'])
            : null;

        $prodiName = $studyProgram
            ? $studyProgram->degree.' '.$studyProgram->name
            : ($validated['prodi'] ?? null);

        $facultyId = $validated['faculty_id'] ?? $studyProgram?->faculty_id;

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'faculty_id' => $facultyId,
            'avatar_path' => $avatarPath,
        ]);

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'study_program_id' => $studyProgram?->id,
                'prodi' => $prodiName,
                'angkatan' => $validated['angkatan'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'linkedin_url' => $validated['linkedin_url'] ?? null,
            ]
        );

        return redirect()
            ->route('profile.show')
            ->with('status', 'Profil akademik berhasil diperbarui.');
    }
}
