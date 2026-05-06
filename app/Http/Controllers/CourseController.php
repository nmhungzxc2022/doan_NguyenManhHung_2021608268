<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display a listing of all courses with search, filter and sort.
     */
    public function index(Request $request): View
    {
        $query = Course::with('instructor');

        // Search by title only
        if ($request->has('search') && !empty($request->get('search'))) {
            $search = $request->get('search');
            $query->where('title', 'like', '%' . $search . '%');
        }

        // Filter by status
        if ($request->has('status') && !empty($request->get('status'))) {
            $status = $request->get('status');
        } else {
            $status = 'all'; // Default: show all published courses
        }

        if ($status === 'published') {
            // "Đang học" - Show only courses purchased by authenticated user
            if (auth()->check()) {
                $purchasedCourseIds = auth()->user()->orders()
                    ->where('status', 'completed')
                    ->pluck('course_id')
                    ->unique()
                    ->toArray();
                
                if (count($purchasedCourseIds) > 0) {
                    $query->whereIn('id', $purchasedCourseIds);
                } else {
                    // User has no purchased courses
                    $query->whereRaw('1 = 0');
                }
            } else {
                // Not authenticated, show no courses
                $query->whereRaw('1 = 0');
            }
        } elseif ($status === 'draft') {
            // Show draft courses
            $query->where('status', 'draft');
        } else {
            // 'all' - Show all published courses (default)
            $query->where('status', 'published');
        }

        // Sort
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'ASC');
                break;
            case 'price_desc':
                $query->orderBy('price', 'DESC');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'DESC');
                break;
        }

        $courses = $query->paginate(12)->appends($request->query());
        
        // Get purchased course IDs for authenticated user
        $purchasedCourseIds = [];
        if (auth()->check()) {
            $purchasedCourseIds = auth()->user()->orders()
                ->where('status', 'completed')
                ->pluck('course_id')
                ->unique()
                ->toArray();
        }
        
        return view('pages.courses', compact('courses', 'purchasedCourseIds'));
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course): View
    {
        // Load course with instructor and lessons (sorted by order)
        $course->load(['instructor', 'lessons' => function ($query) {
            $query->orderBy('order', 'asc');
        }]);

        // Check if user has purchased this course
        $isPurchased = false;
        if (auth()->check()) {
            $isPurchased = auth()->user()->orders()
                ->where('course_id', $course->id)
                ->where('status', 'completed')
                ->exists();
        }

        return view('courses.show', compact('course', 'isPurchased'));
    }

    /**
     * Remove the specified course from storage.
     */
    public function destroy(Course $course): RedirectResponse
    {
        if (!auth()->check() || (auth()->user()->role !== 'admin' && auth()->id() !== $course->instructor_id)) {
            abort(403, 'Bạn không có quyền xóa khóa học này.');
        }

        // Delete thumbnail file if this course uses a local public storage URL.
        if (!empty($course->image_url) && str_starts_with($course->image_url, '/storage/')) {
            $relativePath = ltrim(str_replace('/storage/', '', $course->image_url), '/');
            if (!empty($relativePath) && Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
            }
        }

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Đã xóa khóa học thành công.');
    }
}

