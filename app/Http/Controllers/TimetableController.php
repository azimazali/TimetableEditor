<?php

namespace App\Http\Controllers;

use App\Models\Day;
use App\Models\Group;
use App\Models\Hall;
use App\Models\Subject;
use App\Models\Timetable;
use App\Models\User;
use App\Services\IcsExportService;
use App\Services\TimetableClashService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TimetableController extends Controller
{
    public function __construct(
        private TimetableClashService $clashService,
        private IcsExportService $icsExportService
    ) {
    }

    /**
     * Display a listing of the resource (with multi-criteria filtering).
     */
    public function index(Request $request)
    {
        $filters = [
            'group_id' => $request->query('group_id'),
            'hall_id' => $request->query('hall_id'),
            'lecturer_id' => $request->query('lecturer_id'),
            'subject_id' => $request->query('subject_id'),
        ];

        $query = Timetable::with(['day', 'subject.lecturer', 'hall', 'group']);
        $this->applyFilters($query, $filters);

        $timetables = $query->orderBy('day_id')->orderBy('time_from')->get();

        return $this->renderTimetableView($request, $timetables, [
            'pageTitle' => 'Timetable Schedule',
            'pageSubtitle' => null,
            'isPersonalView' => false,
            'personalNotice' => null,
            'filters' => $filters,
            'baseRoute' => 'timetables.index',
        ]);
    }

    /**
     * Display the logged-in user's personalized timetable.
     */
    public function myTimetable(Request $request)
    {
        $user = $request->user();
        $query = Timetable::with(['day', 'subject.lecturer', 'hall', 'group']);
        $personalNotice = null;
        $subtitle = null;

        if ($user->isStudent()) {
            if ($user->group_id) {
                $query->where('group_id', $user->group_id);
                $user->loadMissing('group');
                $subtitle = 'Showing classes for your group: ' . ($user->group ? "{$user->group->name} ({$user->group->part})" : '');
            } else {
                $query->whereRaw('1 = 0');
                $personalNotice = 'You have not been assigned to a group yet. Ask an administrator to assign your group so your personal timetable appears here.';
            }
        } elseif ($user->isLecturer()) {
            $query->whereHas('subject', fn (Builder $q) => $q->where('lecturer_id', $user->id));
            $subtitle = "Showing classes taught by {$user->name}";
        } else {
            $subtitle = 'Administrator view — showing all scheduled classes';
        }

        $timetables = $query->orderBy('day_id')->orderBy('time_from')->get();

        return $this->renderTimetableView($request, $timetables, [
            'pageTitle' => 'My Timetable',
            'pageSubtitle' => $subtitle,
            'isPersonalView' => true,
            'personalNotice' => $personalNotice,
            'filters' => [],
            'baseRoute' => 'timetables.mine',
        ]);
    }

    /**
     * Export filtered or personal timetable as an .ics (iCalendar) file.
     */
    public function exportIcs(Request $request): Response
    {
        $user = $request->user();
        $query = Timetable::with(['day', 'subject.lecturer', 'hall', 'group']);
        $calendarName = 'TimetableEditor Schedule';
        $filename = 'timetable.ics';

        if ($request->boolean('mine')) {
            $calendarName = "{$user->name} - My Timetable";
            $filename = 'my-timetable.ics';

            if ($user->isStudent()) {
                if ($user->group_id) {
                    $query->where('group_id', $user->group_id);
                } else {
                    $query->whereRaw('1 = 0');
                }
            } elseif ($user->isLecturer()) {
                $query->whereHas('subject', fn (Builder $q) => $q->where('lecturer_id', $user->id));
            }
        } else {
            $this->applyFilters($query, [
                'group_id' => $request->query('group_id'),
                'hall_id' => $request->query('hall_id'),
                'lecturer_id' => $request->query('lecturer_id'),
                'subject_id' => $request->query('subject_id'),
            ]);
        }

        $timetables = $query->orderBy('day_id')->orderBy('time_from')->get();
        $icsContent = $this->icsExportService->generate($timetables, $calendarName);

        return response($icsContent, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['group_id'])) {
            $query->where('group_id', $filters['group_id']);
        }
        if (!empty($filters['hall_id'])) {
            $query->where('hall_id', $filters['hall_id']);
        }
        if (!empty($filters['subject_id'])) {
            $query->where('subject_id', $filters['subject_id']);
        }
        if (!empty($filters['lecturer_id'])) {
            $query->whereHas('subject', fn (Builder $q) => $q->where('lecturer_id', $filters['lecturer_id']));
        }
    }

    private function renderTimetableView(Request $request, $timetables, array $meta)
    {
        $viewMode = $request->query('view', 'grid') === 'table' ? 'table' : 'grid';

        $allDays = Day::orderBy('id')->get();
        $usedDayIds = $timetables->pluck('day_id')->unique()->all();
        $days = $allDays->filter(fn ($day) => $day->id <= 5 || in_array($day->id, $usedDayIds, true))->values();
        if ($days->isEmpty()) {
            $days = $allDays;
        }

        $minHour = 8;
        $maxHour = 18;
        foreach ($timetables as $t) {
            if ($t->time_from) {
                $minHour = min($minHour, (int) substr($t->time_from, 0, 2));
            }
            if ($t->time_to) {
                $endHour = (int) substr($t->time_to, 0, 2);
                $endMin = (int) substr($t->time_to, 3, 2);
                $maxHour = max($maxHour, $endMin > 0 ? $endHour + 1 : $endHour);
            }
        }
        $hours = range($minHour, max($minHour + 1, $maxHour - 1));

        $filterOptions = [
            'groups' => Group::orderBy('name')->get(),
            'halls' => Hall::orderBy('lecture_hall_name')->get(),
            'subjects' => Subject::orderBy('subject_code')->get(),
            'lecturers' => User::where('role', User::ROLE_LECTURER)->orderBy('name')->get(),
        ];

        return view('timetables.index', array_merge($meta, [
            'timetables' => $timetables,
            'days' => $days,
            'hours' => $hours,
            'viewMode' => $viewMode,
            'filterOptions' => $filterOptions,
        ]));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $days = Day::pluck('day_name', 'id');

        $halls = Hall::pluck('lecture_hall_name', 'id');

        $subjects = Subject::all()->mapWithKeys(fn ($s) => [$s->id => "{$s->subject_code} - {$s->subject_name}"]);

        $groups = Group::pluck('name', 'id');

        $prefill = [
            'day_id' => $request->query('day_id'),
            'time_from' => $request->query('time_from'),
            'time_to' => $request->query('time_to'),
        ];

        return view('timetables.create', compact('days', 'subjects', 'halls', 'groups', 'prefill'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'day_id' => 'required|exists:days,id',
            'subject_id' => 'required|exists:subjects,id',
            'hall_id' => 'required|exists:halls,id',
            'group_id' => 'required|exists:groups,id',
            'time_from' => 'required|date_format:H:i',
            'time_to' => 'required|date_format:H:i|after:time_from',
        ]);

        $clashes = $this->clashService->findClashes($validated);
        if (!empty($clashes)) {
            return back()->withInput()->withErrors(['clash' => $clashes]);
        }

        Timetable::create([
            'user_id' => auth()->id(),
            'day_id' => $validated['day_id'],
            'subject_id' => $validated['subject_id'],
            'hall_id' => $validated['hall_id'],
            'group_id' => $validated['group_id'],
            'time_from' => $validated['time_from'],
            'time_to' => $validated['time_to'],
        ]);

        return redirect()->route('timetables.index')
            ->with('success', 'Timetable created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Timetable $timetable)
    {
        $timetable->load(['day', 'subject', 'hall', 'group']);

        return view('timetables.show', compact('timetable'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Timetable $timetable)
    {
        $days = Day::pluck('day_name', 'id');

        $halls = Hall::pluck('lecture_hall_name', 'id');

        $subjects = Subject::all()->mapWithKeys(fn ($s) => [$s->id => "{$s->subject_code} - {$s->subject_name}"]);

        $groups = Group::pluck('name', 'id');

        return view('timetables.edit', compact('days', 'subjects', 'halls', 'groups', 'timetable'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Timetable $timetable)
    {
        $validated = $request->validate([
            'day_id' => 'required|exists:days,id',
            'subject_id' => 'required|exists:subjects,id',
            'hall_id' => 'required|exists:halls,id',
            'group_id' => 'required|exists:groups,id',
            'time_from' => 'required|date_format:H:i',
            'time_to' => 'required|date_format:H:i|after:time_from',
        ]);

        $clashes = $this->clashService->findClashes($validated, $timetable->id);
        if (!empty($clashes)) {
            return back()->withInput()->withErrors(['clash' => $clashes]);
        }

        $timetable->update($validated);

        return redirect()->route('timetables.index')
            ->with('success', 'Timetable updated successfully.');
    }

    /**
     * Return halls annotated with availability for the chosen day and time window.
     */
    public function availableHalls(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'day_id' => 'required|exists:days,id',
            'time_from' => 'required|date_format:H:i',
            'time_to' => 'required|date_format:H:i|after:time_from',
            'ignore_id' => 'nullable|integer',
        ]);

        $halls = $this->clashService->getAvailableHalls(
            (int) $validated['day_id'],
            $validated['time_from'],
            $validated['time_to'],
            isset($validated['ignore_id']) ? (int) $validated['ignore_id'] : null
        );

        return response()->json(['halls' => $halls]);
    }

    /**
     * Reschedule a timetable entry via drag-and-drop on the weekly grid.
     */
    public function move(Request $request, Timetable $timetable): JsonResponse
    {
        $validated = $request->validate([
            'day_id' => 'required|exists:days,id',
            'time_from' => 'required|date_format:H:i',
            'time_to' => 'nullable|date_format:H:i|after:time_from',
        ]);

        $timeFrom = $validated['time_from'];
        if (!empty($validated['time_to'])) {
            $timeTo = $validated['time_to'];
        } else {
            // Preserve original duration in minutes
            $origStart = strtotime('1970-01-01 ' . substr($timetable->time_from, 0, 5) . ':00');
            $origEnd = strtotime('1970-01-01 ' . substr($timetable->time_to, 0, 5) . ':00');
            $durationSeconds = max(3600, $origEnd - $origStart);

            $newStart = strtotime('1970-01-01 ' . $timeFrom . ':00');
            $newEnd = min(strtotime('1970-01-01 23:59:00'), $newStart + $durationSeconds);
            $timeTo = date('H:i', $newEnd);
        }

        $proposed = [
            'day_id' => (int) $validated['day_id'],
            'subject_id' => (int) $timetable->subject_id,
            'hall_id' => (int) $timetable->hall_id,
            'group_id' => (int) $timetable->group_id,
            'time_from' => $timeFrom,
            'time_to' => $timeTo,
        ];

        $clashes = $this->clashService->findClashes($proposed, $timetable->id);
        if (!empty($clashes)) {
            return response()->json([
                'success' => false,
                'message' => implode(' ', $clashes),
                'clashes' => $clashes,
            ], 422);
        }

        $timetable->update([
            'day_id' => $proposed['day_id'],
            'time_from' => $proposed['time_from'],
            'time_to' => $proposed['time_to'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Timetable rescheduled successfully.',
            'timetable' => [
                'id' => $timetable->id,
                'day_id' => $timetable->day_id,
                'time_from' => substr($timetable->time_from, 0, 5),
                'time_to' => substr($timetable->time_to, 0, 5),
            ],
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Timetable $timetable)
    {
        $timetable->delete();

        return redirect()->route('timetables.index')
            ->with('success', 'Timetable deleted successfully.');
    }
}
