<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Hall;
use App\Models\Subject;
use App\Models\User;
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
    public function index()
    {
        $studentsCount = User::count();
        $groupsCount = Group::count();
        $subjectsCount = Subject::count();
        $hallsCount = Hall::count();
        return view('home', compact('studentsCount', 'groupsCount', 'subjectsCount', 'hallsCount'));
    }
}
