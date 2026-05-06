<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CourseController extends Controller
{
    /**
     * Show the form for creating a new course.
     */
    public function create(): View
    {
        // Get all instructors (users with instructor role)
        $instructors = User::where('role', 'instructor')->get();

        return view('admin.courses.create', compact('instructors'));
    }

    /**
     * Store a newly created course in database.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate input data
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:courses,title',
            'description' => 'required|string|min:10',
            'price' => 'required|numeric|min:0',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
            'instructor_id' => 'required|exists:users,id',
            'status' => 'in:draft,published',
        ], [
            'title.required' => 'Tiêu đề khóa học không được để trống',
            'title.unique' => 'Tiêu đề khóa học đã tồn tại',
            'description.required' => 'Mô tả khóa học không được để trống',
            'description.min' => 'Mô tả phải có ít nhất 10 ký tự',
            'price.required' => 'Giá tiền không được để trống',
            'price.numeric' => 'Giá tiền phải là một số',
            'price.min' => 'Giá tiền không được âm',
            'thumbnail.image' => 'Ảnh phải là file ảnh',
            'thumbnail.mimes' => 'Ảnh thumbnail chỉ hỗ trợ định dạng: jpeg, png, jpg, gif',
            'thumbnail.max' => 'Ảnh thumbnail không được vượt quá 2MB',
            'instructor_id.required' => 'Vui lòng chọn giảng viên',
            'instructor_id.exists' => 'Giảng viên được chọn không tồn tại',
        ]);

        try {
            // Handle thumbnail upload
            $imageUrl = null;
            if ($request->hasFile('thumbnail')) {
                $path = $request->file('thumbnail')->store('courses', 'public');
                $imageUrl = Storage::url($path);
            }

            // Create new course
            $course = Course::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'image_url' => $imageUrl,
                'instructor_id' => $validated['instructor_id'],
                'status' => $validated['status'] ?? 'draft',
            ]);

            return redirect()->route('courses.show', $course->id)
                ->with('success', 'Khóa học đã được tạo thành công!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Có lỗi xảy ra khi tạo khóa học: ' . $e->getMessage());
        }
    }

    /**
     * Toggle course status between draft and published.
     */
    public function toggleStatus(Course $course): RedirectResponse
    {
        $currentUser = auth()->user();
        $isAdmin = strtolower((string) ($currentUser->role ?? '')) === 'admin';
        $isOwnerInstructor = $course->instructor_id === auth()->id();

        // Only admin or the course owner can toggle status
        if (!$isAdmin && !$isOwnerInstructor) {
            return back()->with('error', 'Bạn không có quyền chỉnh sửa khóa học này');
        }

        try {
            // Toggle status
            $newStatus = $course->status === 'draft' ? 'published' : 'draft';
            $course->update(['status' => $newStatus]);

            $statusLabel = $newStatus === 'published' ? 'công khai' : 'nháp';
            return redirect()->route('courses.show', $course->id)
                ->with('success', "Khóa học đã được chuyển sang trạng thái {$statusLabel}");
        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}

