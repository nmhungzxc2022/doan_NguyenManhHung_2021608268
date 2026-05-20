<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\QuizQuestionController;
use App\Http\Controllers\Admin\QuizAnswerController;
use App\Http\Controllers\Admin\RevenueController;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// VNPay Callback - Completely bypass all middleware
Route::get('/payment/vnpay-return', [PaymentController::class, 'return'])->name('payment.return');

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
    Route::match(['post', 'put', 'patch'], '/profile/update', [ProfileController::class, 'update'])->name('profile.update');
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

    // Invoice routes (require authentication)
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.download-pdf');

    // Assignment routes (require authentication)
    Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
    Route::get('/assignment-submissions/{submission}/download', [AssignmentController::class, 'download'])->name('assignment-submissions.download');

    // Student quiz routes
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/start', [QuizController::class, 'start'])->name('quizzes.start');
    Route::get('/quizzes/{quiz}/attempt/{attempt}', [QuizController::class, 'attempt'])->name('quizzes.attempt');
    Route::post('/quizzes/{quiz}/submit/{attempt}', [QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{quiz}/result/{attempt}', [QuizController::class, 'result'])->name('quizzes.result');
    
    // Inline quiz endpoint - check answer for video quiz
    Route::post('/api/quizzes/check-answer', [QuizController::class, 'checkAnswer'])->name('api.quizzes.check-answer');
});

// Admin routes - Course management for teachers/admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Revenue Dashboard
    Route::get('/revenue', [RevenueController::class, 'index'])->name('revenue.index');

    Route::get('/courses/create', [AdminCourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [AdminCourseController::class, 'store'])->name('courses.store');
    Route::patch('/courses/{course}/toggle-status', [AdminCourseController::class, 'toggleStatus'])->name('courses.toggle-status');
    
    // Lesson routes
    Route::get('/lessons/create', [LessonController::class, 'create'])->name('lessons.create');
    Route::post('/lessons', [LessonController::class, 'store'])->name('lessons.store');
    Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('lessons.edit');
    Route::patch('/lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');

    // Admin quiz routes
    Route::get('/lessons/{lesson}/quizzes/create', [AdminQuizController::class, 'create'])->name('quizzes.create');
    Route::post('/lessons/{lesson}/quizzes', [AdminQuizController::class, 'store'])->name('quizzes.store');
    Route::get('/lessons/{lesson}/quizzes/{quiz}', [AdminQuizController::class, 'show'])->name('quizzes.show');
    Route::get('/lessons/{lesson}/quizzes/{quiz}/edit', [AdminQuizController::class, 'edit'])->name('quizzes.edit');
    Route::patch('/lessons/{lesson}/quizzes/{quiz}', [AdminQuizController::class, 'update'])->name('quizzes.update');
    Route::post('/lessons/{lesson}/quizzes/{quiz}/publish', [AdminQuizController::class, 'publish'])->name('quizzes.publish');
    Route::post('/lessons/{lesson}/quizzes/{quiz}/unpublish', [AdminQuizController::class, 'unpublish'])->name('quizzes.unpublish');
    Route::delete('/lessons/{lesson}/quizzes/{quiz}', [AdminQuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::post('/lessons/{lesson}/quizzes/{quiz}/reorder-questions', [AdminQuizController::class, 'reorderQuestions'])->name('quizzes.reorder-questions');

    // Admin quiz question routes
    Route::get('/lessons/{lesson}/quizzes/{quiz}/questions/create', [QuizQuestionController::class, 'create'])->name('questions.create');
    Route::post('/lessons/{lesson}/quizzes/{quiz}/questions', [QuizQuestionController::class, 'store'])->name('questions.store');
    Route::get('/lessons/{lesson}/quizzes/{quiz}/questions/{question}/edit', [QuizQuestionController::class, 'edit'])->name('questions.edit');
    Route::patch('/lessons/{lesson}/quizzes/{quiz}/questions/{question}', [QuizQuestionController::class, 'update'])->name('questions.update');
    Route::delete('/lessons/{lesson}/quizzes/{quiz}/questions/{question}', [QuizQuestionController::class, 'destroy'])->name('questions.destroy');

    // Admin quiz answer routes
    Route::post('/lessons/{lesson}/quizzes/{quiz}/questions/{question}/answers', [QuizAnswerController::class, 'store'])->name('answers.store');
    Route::patch('/lessons/{lesson}/quizzes/{quiz}/questions/{question}/answers/{answer}', [QuizAnswerController::class, 'update'])->name('answers.update');
    Route::delete('/lessons/{lesson}/quizzes/{quiz}/questions/{question}/answers/{answer}', [QuizAnswerController::class, 'destroy'])->name('answers.destroy');
    Route::post('/lessons/{lesson}/quizzes/{quiz}/questions/{question}/reorder-answers', [QuizAnswerController::class, 'reorder'])->name('answers.reorder');

    // Admin assignment routes
    Route::get('/lessons/{lesson}/assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/lessons/{lesson}/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/lessons/{lesson}/assignments/{assignment}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');
    Route::put('/lessons/{lesson}/assignments/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/lessons/{lesson}/assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::put('/lessons/{lesson}/assignments/{assignment}/submissions/{submission}/grade', [AssignmentController::class, 'gradeSubmission'])->name('submissions.grade');
    Route::get('/lessons/{lesson}/assignments/{assignment}', [AssignmentController::class, 'index'])->name('assignments.index');
});

require __DIR__.'/auth.php';
