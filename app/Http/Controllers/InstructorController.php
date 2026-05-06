<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class InstructorController extends Controller
{
    /**
     * Display a listing of all instructors.
     */
    public function index(): View
    {
        $instructors = User::where('role', 'instructor')
            ->withCount('courses')
            ->orderBy('created_at', 'DESC')
            ->paginate(12);

        return view('instructors.index', compact('instructors'));
    }

    /**
     * Display courses by a specific instructor.
     */
    public function show(User $instructor): View
    {
        if ($instructor->role !== 'instructor') {
            abort(404);
        }

        $courses = $instructor->courses()
            ->with('instructor')
            ->paginate(12);

        return view('instructors.show', compact('instructor', 'courses'));
    }
}
