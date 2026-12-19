<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

// Public Home Page
Route::get('/', function () {
    return view('welcome');
});

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();

        $courseCount = $user->role === 'admin'
            ? Course::count()
            : $user->courses()->count();

        $studentCount = Student::count();

        return view('dashboard', compact('courseCount', 'studentCount'));
    })->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Course Search
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course Routes
    Route::resource('courses', CourseController::class);

    // Student List
    Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');

    // Student Data
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Create Student Form
    Route::get('/students/create', function () {
        return view('student.create');
    })->name('students.create');

    // Store Student
    Route::post('/students', function (Request $request) {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully!');
    })->name('students.store');

    // Show Student
    Route::get('/students/{id}', function ($id) {
        $student = Student::findOrFail($id);

        return view('student.detail', compact('student'));
    })->name('students.show');

    // Edit Student
    Route::get('/students/{id}/edit', function ($id) {
        $student = Student::findOrFail($id);

        return view('student.edit', compact('student'));
    })->name('students.edit');

    // Update Student
    Route::put('/students/{id}', function (Request $request, $id) {

        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]);

        $student->update($validated);

        return redirect()->route('students.show', $student->id)
            ->with('success', 'Student updated successfully!');
    })->name('students.update');

    // Delete Student
    Route::delete('/students/{id}', function ($id) {

        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    })->name('students.destroy');

});
