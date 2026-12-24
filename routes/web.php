<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    Route::get('/my-timetable', [App\Http\Controllers\TimetableController::class, 'myTimetable'])->name('timetables.mine');
    Route::get('/timetables', [App\Http\Controllers\TimetableController::class, 'index'])->name('timetables.index');
    Route::get('/timetables/export/ics', [App\Http\Controllers\TimetableController::class, 'exportIcs'])->name('timetables.export.ics');

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/students', [App\Http\Controllers\StudentController::class, 'index'])->name('students.index');
        Route::get('/students/create', [App\Http\Controllers\StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [App\Http\Controllers\StudentController::class, 'store'])->name('students.store');
        Route::get('/students/{student}', [App\Http\Controllers\StudentController::class, 'show'])->name('students.show');
        Route::get('/students/{student}/edit', [App\Http\Controllers\StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{student}', [App\Http\Controllers\StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}', [App\Http\Controllers\StudentController::class, 'destroy'])->name('students.destroy');

        Route::get('/subjects', [App\Http\Controllers\SubjectController::class, 'index'])->name('subjects.index');
        Route::get('/subjects/create', [App\Http\Controllers\SubjectController::class, 'create'])->name('subjects.create');
        Route::post('/subjects', [App\Http\Controllers\SubjectController::class, 'store'])->name('subjects.store');
        Route::get('/subjects/{subject}', [App\Http\Controllers\SubjectController::class, 'show'])->name('subjects.show');
        Route::get('/subjects/{subject}/edit', [App\Http\Controllers\SubjectController::class, 'edit'])->name('subjects.edit');
        Route::put('/subjects/{subject}', [App\Http\Controllers\SubjectController::class, 'update'])->name('subjects.update');
        Route::delete('/subjects/{subject}', [App\Http\Controllers\SubjectController::class, 'destroy'])->name('subjects.destroy');

        Route::get('/groups', [App\Http\Controllers\GroupController::class, 'index'])->name('groups.index');
        Route::get('/groups/create', [App\Http\Controllers\GroupController::class, 'create'])->name('groups.create');
        Route::post('/groups', [App\Http\Controllers\GroupController::class, 'store'])->name('groups.store');
        Route::get('/groups/{group}', [App\Http\Controllers\GroupController::class, 'show'])->name('groups.show');
        Route::get('/groups/{group}/edit', [App\Http\Controllers\GroupController::class, 'edit'])->name('groups.edit');
        Route::put('/groups/{group}', [App\Http\Controllers\GroupController::class, 'update'])->name('groups.update');
        Route::delete('/groups/{group}', [App\Http\Controllers\GroupController::class, 'destroy'])->name('groups.destroy');

        Route::get('/halls', [App\Http\Controllers\HallController::class, 'index'])->name('halls.index');
        Route::get('/halls/create', [App\Http\Controllers\HallController::class, 'create'])->name('halls.create');
        Route::post('/halls', [App\Http\Controllers\HallController::class, 'store'])->name('halls.store');
        Route::get('/halls/{hall}', [App\Http\Controllers\HallController::class, 'show'])->name('halls.show');
        Route::get('/halls/{hall}/edit', [App\Http\Controllers\HallController::class, 'edit'])->name('halls.edit');
        Route::put('/halls/{hall}', [App\Http\Controllers\HallController::class, 'update'])->name('halls.update');
        Route::delete('/halls/{hall}', [App\Http\Controllers\HallController::class, 'destroy'])->name('halls.destroy');

        Route::get('/timetables/available-halls', [App\Http\Controllers\TimetableController::class, 'availableHalls'])->name('timetables.available-halls');
        Route::get('/timetables/create', [App\Http\Controllers\TimetableController::class, 'create'])->name('timetables.create');
        Route::post('/timetables', [App\Http\Controllers\TimetableController::class, 'store'])->name('timetables.store');
        Route::get('/timetables/{timetable}/edit', [App\Http\Controllers\TimetableController::class, 'edit'])->name('timetables.edit');
        Route::put('/timetables/{timetable}', [App\Http\Controllers\TimetableController::class, 'update'])->name('timetables.update');
        Route::patch('/timetables/{timetable}/move', [App\Http\Controllers\TimetableController::class, 'move'])->name('timetables.move');
        Route::delete('/timetables/{timetable}', [App\Http\Controllers\TimetableController::class, 'destroy'])->name('timetables.destroy');
    });

    Route::get('/timetables/{timetable}', [App\Http\Controllers\TimetableController::class, 'show'])->name('timetables.show');
});

Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('contact');
