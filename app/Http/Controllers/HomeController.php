<?php

namespace App\Http\Controllers;

use App\Models\Day;
use App\Models\Group;
use App\Models\Hall;
use App\Models\Subject;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $studentsCount = User::count();
        $groupsCount = Group::count();
        $subjectsCount = Subject::count();
        $hallsCount = Hall::count();

        $todayName = now()->format('l');
        $todayDay = Day::where('day_name', $todayName)->first();
        $user = $request->user();

        $todayClasses = collect();
        if ($todayDay) {
            $query = Timetable::with(['subject.lecturer', 'hall', 'group'])
                ->where('day_id', $todayDay->id)
                ->orderBy('time_from');

            if ($user->isStudent()) {
                if ($user->group_id) {
                    $query->where('group_id', $user->group_id);
                } else {
                    $query->whereRaw('1 = 0');
                }
            } elseif ($user->isLecturer()) {
                $query->whereHas('subject', fn (Builder $q) => $q->where('lecturer_id', $user->id));
            }

            $todayClasses = $query->get();
        }

        return view('home', compact(
            'studentsCount',
            'groupsCount',
            'subjectsCount',
            'hallsCount',
            'todayName',
            'todayClasses'
        ));
    }
}
