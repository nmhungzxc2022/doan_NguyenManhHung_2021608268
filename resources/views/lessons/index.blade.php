@extends('layouts.app')

@section('title', 'Học bài - E-Learning')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Khóa học: {{ $course->title }}</h1>
            <p class="text-gray-600">Giảng viên: {{ $course->instructor->name }}</p>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Video Player -->
            <div class="lg:col-span-3">
                <div class="bg-black rounded-lg overflow-hidden shadow-lg mb-8">
                    <div class="bg-gray-900 w-full aspect-video flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-20 h-20 text-gray-600 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path>
                            </svg>
                            <p class="text-gray-400">Video player</p>
                        </div>
                    </div>
                </div>

                <!-- Lesson Info -->
                <div class="bg-white rounded-lg shadow p-8">
                    @if($selectedLesson)
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ $selectedLesson->title }}</h2>
                        @if($selectedLesson->type === 'text' && $selectedLesson->content)
                            <p class="text-gray-600 mb-6">
                                {{ $selectedLesson->content }}
                            </p>
                        @else
                            <p class="text-gray-600 mb-6">
                                Bài học này chứa video hướng dẫn chi tiết. Vui lòng xem video ở trên để học thêm.
                            </p>
                        @endif
                    @else
                        <p class="text-gray-600">Khóa học này chưa có bài học nào.</p>
                    @endif
                    
                    <div class="bg-blue-50 border-l-4 border-blue-600 p-4 rounded">
                        <p class="text-gray-700">
                            <strong>💡 Ghi chú:</strong> Hãy thực hành bài tập để hiểu rõ hơn về các khái niệm.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Sidebar - Lessons List -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6 sticky top-20">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Danh sách bài học</h3>
                    
                    <div class="space-y-2" id="lessons-list">
                        @forelse($course->lessons as $lesson)
                            @if($selectedLesson && $lesson->id === $selectedLesson->id)
                                <!-- Current Lesson -->
                                <div class="p-4 bg-blue-50 border border-blue-300 rounded-lg lesson-item" data-lesson-id="{{ $lesson->id }}">
                                    <div class="flex items-start">
                                        <span class="inline-flex items-center justify-center h-6 w-6 rounded-full bg-blue-600 text-white text-xs font-bold mr-3 flex-shrink-0">{{ $lesson->order }}</span>
                                        <div>
                                            <p class="font-medium text-gray-900 text-sm">{{ $lesson->title }}</p>
                                            <span class="inline-block mt-1 px-2 py-1 bg-green-100 text-green-800 text-xs rounded font-medium">Đang học</span>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Other Lessons -->
                                <button class="w-full text-left p-4 hover:bg-gray-50 rounded-lg transition border border-gray-200 lesson-item lesson-btn" data-lesson-id="{{ $lesson->id }}">
                                    <div class="flex items-start">
                                        <span class="inline-flex items-center justify-center h-6 w-6 rounded-full bg-gray-300 text-white text-xs font-bold mr-3 flex-shrink-0">{{ $lesson->order }}</span>
                                        <div>
                                            <p class="font-medium text-gray-900 text-sm">{{ $lesson->title }}</p>
                                            <p class="text-gray-500 text-xs mt-1">Chưa hoàn thành</p>
                                        </div>
                                    </div>
                                </button>
                            @endif
                        @empty
                            <div class="p-4 text-center text-gray-500">
                                <p>Chưa có bài học nào</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Progress -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <p class="text-sm text-gray-600 mb-2">Tiến độ khóa học</p>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            @php
                                $totalLessons = $course->lessons->count();
                                $progress = $totalLessons > 0 ? ceil((1 / $totalLessons) * 100) : 0;
                            @endphp
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                        </div>
                        <p class="text-xs text-gray-600 mt-2">{{ $progress }}% hoàn thành</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get current lesson from URL parameter or use first lesson
    const urlParams = new URLSearchParams(window.location.search);
    const currentLessonId = urlParams.get('lesson_id');
    
    // Handle lesson button clicks
    document.querySelectorAll('.lesson-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const lessonId = this.getAttribute('data-lesson-id');
            // Redirect with lesson_id parameter
            window.location.href = window.location.pathname + '?lesson_id=' + lessonId;
        });
    });
});
</script>
@endsection
