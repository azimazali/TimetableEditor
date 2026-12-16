<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('lecturer')->get();

        return view('subjects.index', compact('subjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lecturers = User::where('role', User::ROLE_LECTURER)->orderBy('name')->pluck('name', 'id');

        return view('subjects.create', compact('lecturers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:50',
            'subject_name' => 'required|string|max:255',
            'lecturer_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', User::ROLE_LECTURER),
            ],
            'lecturer_name' => 'nullable|string|max:255|required_without:lecturer_id',
        ]);

        if (!empty($validated['lecturer_id'])) {
            $validated['lecturer_name'] = User::find($validated['lecturer_id'])?->name ?? $validated['lecturer_name'];
        }

        Subject::create($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        $subject->load('lecturer');

        return view('subjects.show', compact('subject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        $lecturers = User::where('role', User::ROLE_LECTURER)->orderBy('name')->pluck('name', 'id');

        return view('subjects.edit', compact('subject', 'lecturers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:50',
            'subject_name' => 'required|string|max:255',
            'lecturer_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', User::ROLE_LECTURER),
            ],
            'lecturer_name' => 'nullable|string|max:255|required_without:lecturer_id',
        ]);

        if (!empty($validated['lecturer_id'])) {
            $validated['lecturer_name'] = User::find($validated['lecturer_id'])?->name ?? $validated['lecturer_name'];
        }

        $subject->update($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        if ($subject->timetables()->exists()) {
            return redirect()->route('subjects.index')
                ->with('error', 'Subject cannot be deleted because it is used in a timetable.');
        }

        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }
}
