<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// VNPay Callback - Completely bypass all middleware
// This MUST be outside any middleware groups
Route::get('/payment/return', [PaymentController::class, 'return'])->name('payment.return');

// Public routes - No authentication required
Route::get('/', function () {
    return view('pages.home');
})->name('home');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/instructors', [InstructorController::class, 'index'])->name('instructors.index');
Route::get('/instructors/{instructor}', [InstructorController::class, 'show'])->name('instructors.show');

// Info pages
Route::get('/help', function () {
    return view('pages.help');
})->name('help');

Route::get('/faq', function () {
    return view('pages.faq');
})->name('faq');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/news', function () {
    return view('pages.news');
})->name('news');

// Dashboard - Requires authentication and verification
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Protected routes - User profile and settings
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    // Checkout and Lessons routes
    Route::get('/checkout/{course}', function (Course $course) {
        $course->load('instructor');
        return view('checkout.index', compact('course'));
    })->name('checkout');
    
    // View specific lesson with video playback
    // whereNumber ensures this matches numeric lesson IDs only, avoiding /lessons/{course} route
    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])
        ->whereNumber('lesson')
        ->name('lessons.show');

    Route::get('/lessons/{course}', function (Course $course, Request $request) {
        $course->load(['instructor', 'lessons' => function ($query) {
            $query->orderBy('order', 'asc');
        }]);
        
        // Get selected lesson or use first lesson
        $selectedLesson = null;
        if ($request->has('lesson_id')) {
            $selectedLesson = $course->lessons->firstWhere('id', $request->get('lesson_id'));
        }
        if (!$selectedLesson) {
            $selectedLesson = $course->lessons->first();
        }
        
        return view('lessons.index', compact('course', 'selectedLesson'));
    })->name('lessons.index');

    // Payment routes (require authentication)
    Route::post('/payment/create/{course}', [PaymentController::class, 'create'])->name('payment.create');
    Route::get('/payment/success/{order}', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/error/{order}', [PaymentController::class, 'error'])->name('payment.error');
});

// Admin routes - Course management for teachers/admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/courses/create', [AdminCourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [AdminCourseController::class, 'store'])->name('courses.store');
    Route::patch('/courses/{course}/toggle-status', [AdminCourseController::class, 'toggleStatus'])->name('courses.toggle-status');
    
    // Lesson routes
    Route::get('/lessons/create', [LessonController::class, 'create'])->name('lessons.create');
    Route::post('/lessons', [LessonController::class, 'store'])->name('lessons.store');
    Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('lessons.edit');
    Route::patch('/lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');
});

require __DIR__.'/auth.php';
