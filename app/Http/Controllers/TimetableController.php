<?php

namespace App\Http\Controllers;

use App\Models\Day;
use App\Models\Group;
use App\Models\Hall;
use App\Models\Subject;
use App\Models\Timetable;
use App\Services\TimetableClashService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function __construct(private TimetableClashService $clashService)
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $timetables = Timetable::with(['day', 'subject', 'hall', 'group'])
            ->orderBy('day_id')
            ->orderBy('time_from')
            ->get();

        return view('timetables.index', compact('timetables'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $days = Day::pluck('day_name', 'id');

        $halls = Hall::pluck('lecture_hall_name', 'id');

        $subjects = Subject::all()->mapWithKeys(fn ($s) => [$s->id => "{$s->subject_code} - {$s->subject_name}"]);

        $groups = Group::pluck('name', 'id');

        return view('timetables.create', compact('days', 'subjects', 'halls', 'groups'));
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
     * Remove the specified resource from storage.
     */
    public function destroy(Timetable $timetable)
    {
        $timetable->delete();

        return redirect()->route('timetables.index')
            ->with('success', 'Timetable deleted successfully.');
    }
}
