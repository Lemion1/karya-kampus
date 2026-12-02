<?php

namespace App\Http\Controllers;

use App\Enums\PublicationCategory;
use App\Enums\UserRole;
use App\Models\Faculty;
use App\Models\Publication;
use App\Models\StudyProgram;
use App\Models\Topic;
use App\Models\User;
use Illuminate\View\View;

class ExploreController extends Controller
{
    public function index(): View
    {
        $publications = Publication::published()
            ->with(['user', 'topics'])
            ->latest('published_at')
            ->paginate(9);

        return view('explore.index', [
            'publications' => $publications,
            'categories' => PublicationCategory::cases(),
            'topics' => Topic::query()->orderBy('name')->get(),
            'faculties' => Faculty::query()
                ->withCount(['studyPrograms', 'publications'])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function byFaculty(Faculty $faculty): View
    {
        $faculty->load([
            'studyPrograms' => fn ($q) => $q->orderBy('degree')->orderBy('name'),
            'users' => fn ($q) => $q->with('profile.studyProgram')->orderBy('name'),
        ]);

        $publications = $faculty->publications()
            ->published()
            ->with(['user', 'topics'])
            ->latest('published_at')
            ->paginate(9);

        return view('explore.faculty', [
            'faculty' => $faculty,
            'publications' => $publications,
        ]);
    }

    public function byStudyProgram(StudyProgram $studyProgram): View
    {
        $studyProgram->load([
            'faculty',
            'profiles.user' => fn ($q) => $q->orderBy('name'),
        ]);

        $userIds = $studyProgram->profiles->pluck('user_id')->filter()->values();

        $publications = Publication::published()
            ->whereIn('user_id', $userIds)
            ->with(['user', 'topics'])
            ->latest('published_at')
            ->paginate(9);

        return view('explore.study-program', [
            'studyProgram' => $studyProgram,
            'contributors' => $studyProgram->profiles->pluck('user')->filter()->values(),
            'publications' => $publications,
        ]);
    }

    public function byCategory(PublicationCategory $category): View
    {
        $publications = Publication::published()
            ->where('category', $category)
            ->with(['user', 'topics'])
            ->latest('published_at')
            ->paginate(9);

        return view('explore.category', [
            'category' => $category,
            'publications' => $publications,
        ]);
    }

    public function contributorPublication(User $contributor, Publication $publication): View
    {
        $publication->load(['user.faculty', 'topics', 'comments.user']);

        return view('explore.contributor-publication', [
            'contributor' => $contributor,
            'publication' => $publication,
        ]);
    }

    public function byContributorId(int $id): View
    {
        $contributor = User::query()->with('faculty', 'profile')->findOrFail($id);
        $publications = $contributor->publications()
            ->published()
            ->with('topics')
            ->latest('published_at')
            ->paginate(9);

        return view('explore.index', [
            'publications' => $publications,
            'categories' => PublicationCategory::cases(),
            'topics' => Topic::query()->orderBy('name')->get(),
            'contributor' => $contributor,
        ]);
    }

    public function archive(int $year, string $month): View
    {
        $publications = Publication::published()
            ->whereYear('published_at', $year)
            ->with(['user', 'topics'])
            ->latest('published_at')
            ->paginate(9);

        return view('explore.index', [
            'publications' => $publications,
            'categories' => PublicationCategory::cases(),
            'topics' => Topic::query()->orderBy('name')->get(),
            'archiveLabel' => "{$month} {$year}",
        ]);
    }

    public function byRole(string $role): View
    {
        $userRole = UserRole::from($role);
        $contributors = User::query()
            ->where('role', $userRole)
            ->with('faculty')
            ->orderBy('name')
            ->get();

        return view('explore.role', [
            'role' => $userRole,
            'contributors' => $contributors,
        ]);
    }
}
