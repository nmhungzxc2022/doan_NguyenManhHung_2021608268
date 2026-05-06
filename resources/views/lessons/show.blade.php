@extends('layouts.app')

@section('title', $lesson->title . ' - E-Learning')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2">
                <li>
                    <a href="{{ route('courses.index') }}" class="text-blue-600 hover:text-blue-800">Khóa học</a>
                </li>
                <li class="text-gray-400">/</li>
                <li>
                    <a href="{{ route('courses.show', $course->id) }}" class="text-blue-600 hover:text-blue-800">
                        {{ $course->title }}
                    </a>
                </li>
                <li class="text-gray-400">/</li>
                <li class="text-gray-600">{{ $lesson->title }}</li>
            </ol>
        </nav>

        <!-- Main content grid: Video (70%) + Sidebar (30%) -->
        <div class="grid grid-cols-3 gap-6">
            <!-- Left column: Video player and lesson details (70%) -->
            <div class="col-span-2 space-y-6">
                <!-- Video player container -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    @if($lesson->video_url)
                        <!-- Video -->
                        <div class="bg-black aspect-video flex items-center justify-center">
                            <video 
                                controls 
                                class="w-full h-full bg-black"
                                controlsList="nodownload"
                            >
                                <source src="{{ $lesson->video_url }}" type="video/mp4">
                                Trình duyệt của bạn không hỗ trợ phát video HTML5.
                            </video>
                        </div>
                    @endif

                    <!-- Lesson details below video -->
                    <div class="p-6">
                        <div class="flex items-start justify-between gap-4 mb-3">
                            <h1 class="text-3xl font-bold text-gray-900">
                                {{ $lesson->title }}
                            </h1>

                            @php
                                $currentUser = auth()->user();
                                $canEditLesson = $currentUser && ($currentUser->role === 'admin' || $currentUser->id === $course->instructor_id);
                            @endphp

                            @if($canEditLesson)
                                <a
                                    href="{{ route('admin.lessons.edit', $lesson->id) }}"
                                    class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-2 rounded-lg transition"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793z" />
                                        <path d="M11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.829-2.828z" />
                                    </svg>
                                    Sửa bài học
                                </a>
                            @endif
                        </div>

                        @if(! $lesson->video_url && $lesson->content)
                            <div class="prose prose-sm max-w-none bg-gray-50 border border-gray-200 rounded-lg p-5">
                                {!! $lesson->content !!}
                            </div>
                        @endif

                        <!-- Course title and instructor -->
                        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-200 mt-6">
                            <div>
                                <p class="text-sm text-gray-600">Khóa học:</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $course->title }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Giảng viên:</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $course->instructor->name }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right column: Lessons list (30%) -->
            <div class="col-span-1">
                <div class="bg-white rounded-lg shadow-lg sticky top-24">
                    <!-- Sidebar header -->
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-4">
                        <h3 class="text-lg font-bold">Danh sách bài học</h3>
                        <p class="text-sm text-blue-100 mt-1">{{ $course->lessons->count() }} bài học</p>
                    </div>

                    <!-- Lessons list -->
                    <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                        @forelse($course->lessons as $courseLessonItem)
                            <a 
                                href="{{ route('lessons.show', $courseLessonItem->id) }}"
                                class="block p-4 hover:bg-blue-50 transition duration-150 border-l-4 {{ $courseLessonItem->id === $lesson->id ? 'border-blue-600 bg-blue-50' : 'border-transparent' }}"
                            >
                                <!-- Lesson title -->
                                <div class="text-xs font-semibold {{ $courseLessonItem->id === $lesson->id ? 'text-blue-600' : 'text-gray-500' }} uppercase tracking-wide">
                                    Bài {{ $loop->iteration }}:
                                </div>

                                <h4 class="text-sm font-semibold {{ $courseLessonItem->id === $lesson->id ? 'text-blue-900' : 'text-gray-900' }} line-clamp-2">
                                    {{ $courseLessonItem->title }}
                                </h4>

                                <!-- Active indicator -->
                                @if($courseLessonItem->id === $lesson->id)
                                    <div class="mt-2 inline-block bg-blue-600 text-white text-xs px-2 py-1 rounded">
                                        Đang học
                                    </div>
                                @endif
                            </a>
                        @empty
                            <div class="p-4 text-center text-gray-500">
                                Chưa có bài học nào trong khóa học này.
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Prevent video downloading for better content protection */
    video::-webkit-media-controls-download-button {
        display: none;
    }

    /* Ensure sidebar sticks when scrolling */
    @media (min-height: 768px) {
        .sticky {
            position: sticky;
        }
    }
</style>
@endsection
