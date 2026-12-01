<?php

namespace App\Http\Controllers;

use App\Models\ClassroomContribution;
use App\Models\Section;
use App\Models\User;
use App\Support\ActivityLog;
use App\Support\Roles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class TeacherController extends Controller
{
    public function overview(Request $request): Response
    {
        $user = $this->teacher($request);
        $sections = $this->sections($user);
        $latest = $this->latestBySection($user);

        $eligible = 0;
        $reached = 0;

        foreach ($latest as $contribution) {
            $eligible += $contribution->learners_eligible;
            $reached += $contribution->learners_reached;
        }

        $newest = $latest->sortByDesc('id')->first();

        return Inertia::render('TeacherOverview', [
            'school' => $user->school?->name,
            'totals' => [
                'classrooms' => $sections->count(),
                'eligible' => $eligible,
                'reached' => $reached,
                'status' => $newest === null ? 'No submission' : 'Pending',
            ],
            'classrooms' => $sections->map(function (Section $section) use ($latest) {
                $contribution = $latest->get($section->id);

                return [
                    'id' => $section->id,
                    'name' => $section->name,
                    'eligible' => $contribution?->learners_eligible,
                    'reached' => $contribution?->learners_reached,
                    'concern' => $contribution?->concern,
                    'status' => $contribution === null ? 'No submission' : 'Pending',
                ];
            })->values(),
        ]);
    }

    public function index(Request $request): Response
    {
        $user = $this->teacher($request);

        return Inertia::render('ClassroomContribution', [
            'school' => $user->school?->name,
            'classrooms' => $this->sections($user)->map(fn (Section $section) => [
                'id' => $section->id,
                'name' => $section->name,
            ])->values(),
            'concerns' => ClassroomContribution::CONCERNS,
            'contributions' => ClassroomContribution::query()
                ->where('user_id', $user->id)
                ->with('section')
                ->latest()
                ->get()
                ->map(fn (ClassroomContribution $contribution) => [
                    'id' => $contribution->id,
                    'classroom' => $contribution->section?->name,
                    'eligible' => $contribution->learners_eligible,
                    'reached' => $contribution->learners_reached,
                    'concern' => $contribution->concern,
                    'status' => 'Pending',
                    'submitted_at' => $contribution->created_at?->timezone(config('app.timezone'))->format('Y-m-d H:i'),
                ])->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->teacher($request);

        $data = $request->validate([
            'section_id' => ['required', 'integer', Rule::exists('sections', 'id')],
            'learners_eligible' => ['required', 'integer', 'min:0', 'max:100000'],
            'learners_reached' => ['required', 'integer', 'min:0', 'lte:learners_eligible'],
            'concern' => ['required', 'string', Rule::in(ClassroomContribution::CONCERNS)],
        ]);

        $section = Section::query()->with('school')->findOrFail($data['section_id']);
        abort_unless($user->school_id !== null && $section->school_id === $user->school_id, 403);

        ClassroomContribution::query()->create([
            'user_id' => $user->id,
            'section_id' => $section->id,
            'learners_eligible' => $data['learners_eligible'],
            'learners_reached' => $data['learners_reached'],
            'concern' => $data['concern'],
            'status' => ClassroomContribution::STATUS_PENDING,
        ]);

        ActivityLog::record(
            $user,
            $section->school_id,
            $section->school?->cluster_id,
            'Classroom contribution saved',
            $section->name.' · reached '.$data['learners_reached'].' of '.$data['learners_eligible'],
        );

        return back();
    }

    private function teacher(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->hasRole(Roles::TEACHER), 403);

        return $user->loadMissing('school');
    }

    /**
     * @return Collection<int, Section>
     */
    private function sections(User $user): Collection
    {
        if ($user->school_id === null) {
            return collect();
        }

        return Section::query()
            ->where('school_id', $user->school_id)
            ->orderBy('name')
            ->get();
    }

    /**
     * @return Collection<int, ClassroomContribution>
     */
    private function latestBySection(User $user): Collection
    {
        return ClassroomContribution::query()
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->unique('section_id')
            ->keyBy('section_id');
    }
}
