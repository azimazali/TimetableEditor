<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::with('group')->orderBy('role')->orderBy('name')->get();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        $groups = Group::orderBy('name')->get();
        $roles = User::ROLES;

        return view('students.create', compact('groups', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => ['nullable', Rule::in(User::ROLES)],
            'group_id' => 'nullable|exists:groups,id',
            'password' => 'required|string|min:6',
            'phone_number' => 'required|string|max:50',
            'address' => 'required|string',
        ]);

        $role = $validated['role'] ?? User::ROLE_STUDENT;

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $role,
            'group_id' => $role === User::ROLE_STUDENT ? ($validated['group_id'] ?? null) : null,
            'password' => Hash::make($validated['password']),
            'phone_number' => $validated['phone_number'],
            'address' => $validated['address'],
        ]);

        return redirect()->route('students.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $student)
    {
        $student->load('group');

        return view('students.show', compact('student'));
    }

    public function edit(User $student)
    {
        $groups = Group::orderBy('name')->get();
        $roles = User::ROLES;

        return view('students.edit', compact('student', 'groups', 'roles'));
    }

    public function update(Request $request, User $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $student->id,
            'role' => ['nullable', Rule::in(User::ROLES)],
            'group_id' => 'nullable|exists:groups,id',
            'phone_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'password' => 'nullable|string|min:6',
        ]);

        $role = $validated['role'] ?? $student->role;

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $role,
            'group_id' => $role === User::ROLE_STUDENT ? ($validated['group_id'] ?? $student->group_id) : null,
            'phone_number' => $validated['phone_number'] ?? $student->phone_number,
            'address' => $validated['address'] ?? $student->address,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $student->update($data);

        return redirect()->route('students.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $student)
    {
        if ($student->timetables()->exists()) {
            return redirect()->route('students.index')
                ->with('error', 'Student cannot be deleted because they are linked to a timetable.');
        }

        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}