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
                                id="lessonVideo"
                                controls 
                                class="w-full h-full bg-black"
                                controlsList="nodownload"
                            >
                                <source src="{{ $lesson->video_url }}" type="video/mp4">
                                Trình duyệt của bạn không hỗ trợ phát video HTML5.
                            </video>
                        </div>
                    @endif

                    <!-- Inline Video Quiz Modal -->
                    <div 
                        id="quizModal" 
                        class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center"
                    >
                        <div class="bg-white rounded-lg shadow-2xl max-w-2xl w-full mx-4 p-8">
                            <!-- Modal Header -->
                            <div class="mb-6">
                                <h2 id="quizTitle" class="text-2xl font-bold text-gray-900">Câu hỏi</h2>
                            </div>

                            <!-- Question Content -->
                            <div class="mb-8">
                                <p id="questionText" class="text-lg text-gray-700 mb-6"></p>
                            </div>

                            <!-- Answer Options -->
                            <div id="answerContainer" class="space-y-3 mb-8">
                                <!-- Answer buttons will be inserted here by JavaScript -->
                            </div>

                            <!-- Error Message -->
                            <div id="errorMessage" class="hidden mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                                <p id="errorText" class="text-red-700 font-semibold"></p>
                            </div>

                            <!-- Loading State -->
                            <div id="loadingState" class="hidden mb-6 text-center">
                                <div class="inline-block">
                                    <div class="loader border-4 border-blue-200 border-t-blue-600 rounded-full w-8 h-8 animate-spin"></div>
                                </div>
                                <p class="text-gray-600 mt-2">Đang kiểm tra...</p>
                            </div>

                            <!-- Success Message -->
                            <div id="successMessage" class="hidden mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <p class="text-green-700 font-semibold text-center">✓ Trả lời đúng! Video sẽ tiếp tục...</p>
                            </div>
                        </div>
                    </div>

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
                                <div class="flex gap-2">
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
                                    @if($lesson->quiz)
                                        <a
                                            href="{{ route('admin.quizzes.edit', [$lesson->id, $lesson->quiz->id]) }}"
                                            class="inline-flex items-center gap-1 text-sm font-semibold text-purple-600 hover:text-purple-800 bg-purple-50 hover:bg-purple-100 px-3 py-2 rounded-lg transition"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                                                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 1 1 0 000 2H3a1 1 0 00-1 1v10a1 1 0 001 1h14a1 1 0 001-1V6a1 1 0 00-1-1h3a1 1 0 000-2h-2a2 2 0 00-2 2v1H4V5zm0 3h12v8H4V8z" />
                                            </svg>
                                            Quản lý Quiz Nội Tuyến
                                        </a>
                                    @else
                                        <a
                                            href="{{ route('admin.quizzes.create', $lesson->id) }}"
                                            class="inline-flex items-center gap-1 text-sm font-semibold text-purple-600 hover:text-purple-800 bg-purple-50 hover:bg-purple-100 px-3 py-2 rounded-lg transition"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10.5 1.5H4a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V9.5M10.5 1.5a1.5 1.5 0 011.5 1.5v3h3a1.5 1.5 0 010 3h-3v3a1.5 1.5 0 01-3 0v-3h-3a1.5 1.5 0 010-3h3V3a1.5 1.5 0 011.5-1.5z" />
                                            </svg>
                                            Tạo Quiz Nội Tuyến
                                        </a>
                                    @endif
                                    <a
                                        href="{{ route('admin.assignments.create', $lesson->id) }}"
                                        class="inline-flex items-center gap-1 text-sm font-semibold text-green-600 hover:text-green-800 bg-green-50 hover:bg-green-100 px-3 py-2 rounded-lg transition"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M10.5 1.5H4a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V9.5M10.5 1.5a1.5 1.5 0 011.5 1.5v3h3a1.5 1.5 0 010 3h-3v3a1.5 1.5 0 01-3 0v-3h-3a1.5 1.5 0 010-3h3V3a1.5 1.5 0 011.5-1.5z" />
                                        </svg>
                                        + Thêm bài tự luận
                                    </a>
                                </div>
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

                        <!-- Tabs: Quiz & Assignment -->
                        <div x-data="{ activeTab: 'quiz' }" class="mt-2">
                            <div class="flex items-center gap-2 border-b border-gray-200 mb-6">
                                <button
                                    type="button"
                                    @click="activeTab = 'quiz'"
                                    :class="activeTab === 'quiz' ? 'border-blue-600 text-blue-600 bg-blue-50' : 'border-transparent text-gray-600 hover:text-gray-900 hover:bg-gray-50'"
                                    class="px-4 py-2 border-b-2 font-semibold rounded-t-lg transition"
                                >
                                    Trắc nghiệm
                                </button>
                                <button
                                    type="button"
                                    @click="activeTab = 'assignment'"
                                    :class="activeTab === 'assignment' ? 'border-blue-600 text-blue-600 bg-blue-50' : 'border-transparent text-gray-600 hover:text-gray-900 hover:bg-gray-50'"
                                    class="px-4 py-2 border-b-2 font-semibold rounded-t-lg transition"
                                >
                                    Bài tập Tự luận
                                </button>
                            </div>

                            <!-- Tab 1: Quiz -->
                            <div x-show="activeTab === 'quiz'" x-cloak class="space-y-4">
                                @if($nonInlineQuiz)
                                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-5">
                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <h3 class="text-lg font-bold text-gray-900">{{ $nonInlineQuiz->title }}</h3>
                                                <p class="text-sm text-gray-600 mt-1">{{ $nonInlineQuiz->description ?? 'Bài kiểm tra trắc nghiệm của bài học này.' }}</p>
                                            </div>
                                            @if($quizAttempt?->passed)
                                                <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-700">Đã đạt</span>
                                            @endif
                                        </div>

                                        <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-gray-600">
                                            <span class="px-3 py-1 bg-white rounded-full border border-gray-200">Số câu: {{ $nonInlineQuiz->questions->count() }}</span>
                                            <span class="px-3 py-1 bg-white rounded-full border border-gray-200">Tổng điểm: {{ $nonInlineQuiz->questions->sum('points') }}</span>
                                        </div>

                                        <div class="mt-5">
                                            @if($quizAttempt)
                                                <div class="space-y-3">
                                                    <div class="inline-flex items-center px-4 py-2 rounded-lg bg-green-50 text-green-700 border border-green-100 font-semibold">
                                                        Đã nộp bài (Điểm: {{ number_format(($quizAttempt->score ?? 0) / 10, 1) }}/10)
                                                    </div>
                                                    <a href="{{ route('quizzes.result', [$nonInlineQuiz, $quizAttempt]) }}" class="inline-flex items-center px-5 py-2.5 rounded-lg bg-green-600 text-white font-semibold hover:bg-green-700 transition">
                                                        Xem kết quả
                                                    </a>
                                                </div>
                                            @else
                                                <a href="{{ route('quizzes.show', $nonInlineQuiz) }}" class="inline-flex items-center px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                                                    Làm bài
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-gray-50 border border-dashed border-gray-300 rounded-xl p-5 text-gray-500">
                                        Chưa có quiz trắc nghiệm cho bài học này.
                                    </div>
                                @endif
                            </div>

                            <!-- Tab 2: Assignment -->
                            <div x-show="activeTab === 'assignment'" x-cloak class="space-y-4">
                                @forelse($assignments as $assignment)
                                    @php
                                        $submission = $assignment->submissions->first();
                                    @endphp
                                    <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
                                        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-4">
                                            <div>
                                                <h3 class="text-lg font-bold text-gray-900">{{ $assignment->title }}</h3>
                                                @if($assignment->due_date)
                                                    <p class="text-sm text-gray-500 mt-1">Hạn nộp: {{ $assignment->due_date->format('d/m/Y H:i') }}</p>
                                                @endif
                                            </div>
                                            @if($submission)
                                                <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full {{ $submission->status === 'graded' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                                    {{ $submission->status === 'graded' ? 'Đã chấm' : 'Đã nộp bài' }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="prose prose-sm max-w-none text-gray-700">
                                            {!! $assignment->description !!}
                                        </div>

                                        <div class="mt-5">
                                            @if($submission)
                                                <div class="rounded-lg bg-blue-50 border border-blue-100 p-4 text-sm text-blue-900">
                                                    <p class="font-semibold">Đã nộp bài</p>
                                                    <p class="mt-1">Chờ chấm điểm</p>
                                                    @if(!is_null($submission->score))
                                                        <p class="mt-1 font-semibold">Điểm: {{ $submission->score }}</p>
                                                    @endif
                                                </div>
                                            @else
                                                <form action="{{ route('assignments.submit', $assignment) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                                    @csrf
                                                    <div>
                                                        <label class="block text-sm font-semibold text-gray-700 mb-2" for="file_{{ $assignment->id }}">Tải bài lên</label>
                                                        <input
                                                            id="file_{{ $assignment->id }}"
                                                            type="file"
                                                            name="file"
                                                            class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700"
                                                            accept=".pdf,.doc,.docx,.zip"
                                                            required
                                                        >
                                                        <p class="text-xs text-gray-500 mt-2">Hỗ trợ PDF, DOC, DOCX, ZIP. Tối đa 10MB.</p>
                                                    </div>
                                                    <button type="submit" class="inline-flex items-center px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                                                        Nộp bài
                                                    </button>
                                                </form>
                                            @endif

                                            @if($canEditLesson)
                                                <div class="mt-3">
                                                    <a href="{{ route('admin.assignments.index', [$lesson, $assignment]) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                                                        Xem thống kê nộp bài →
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="bg-gray-50 border border-dashed border-gray-300 rounded-xl p-5 text-gray-500">
                                        Chưa có bài tập tự luận nào cho bài học này.
                                    </div>
                                @endforelse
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
    [x-cloak] {
        display: none !important;
    }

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

    /* Loader animation */
    .loader {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
</style>

<script>
    // ============================================
    // INLINE VIDEO QUIZ SYSTEM - ANTI-CHEAT VERSION
    // ============================================

    // Initialize quizzes data from server
    window.inlineQuizzes = @json($inlineQuizzes);
    const hasQuizzes = window.inlineQuizzes && window.inlineQuizzes.length > 0;
    
    console.log('🎬 Inline Quizzes Loaded:', window.inlineQuizzes);

    // Assign unique instance IDs to each quiz (important for multiple timestamps)
    if (window.inlineQuizzes && Array.isArray(window.inlineQuizzes)) {
        window.inlineQuizzes = window.inlineQuizzes.map((quiz, idx) => ({
            ...quiz,
            quizInstanceId: `${quiz.id}_${quiz.trigger_timestamp}_${idx}` // Unique ID for tracking
        }));
        console.log('✅ Assigned unique instance IDs:', window.inlineQuizzes);
    }

    // Global state management
    const quizState = {
        completedQuizzes: new Set(),  // Track which quiz instances user has answered correctly
        currentQuiz: null,             // Currently displayed quiz
        isModalOpen: false,            // Modal visibility state
        lastValidTime: 0,              // Last safe playback position (for anti-cheat)
        isSeeking: false,              // Flag to track seeking event
    };

    // Get all DOM elements
    const videoElement = document.getElementById('lessonVideo');
    const quizModal = document.getElementById('quizModal');
    const quizTitle = document.getElementById('quizTitle');
    const questionText = document.getElementById('questionText');
    const answerContainer = document.getElementById('answerContainer');
    const errorMessage = document.getElementById('errorMessage');
    const errorText = document.getElementById('errorText');
    const loadingState = document.getElementById('loadingState');
    const successMessage = document.getElementById('successMessage');

    if (!videoElement) {
        console.warn('⚠️ Video element not found');
    }

    // ============================================
    // HELPER FUNCTIONS
    // ============================================

    /**
     * Get all incomplete quizzes that should appear before a given time
     */
    function getIncompleteQuizzesUpTo(maxTime) {
        return window.inlineQuizzes.filter(q => 
            q.trigger_timestamp <= maxTime && 
            !quizState.completedQuizzes.has(q.quizInstanceId)
        );
    }

    /**
     * Get the first incomplete quiz (by trigger_timestamp order)
     */
    function getFirstIncompleteQuiz() {
        return window.inlineQuizzes
            .sort((a, b) => a.trigger_timestamp - b.trigger_timestamp)
            .find(q => !quizState.completedQuizzes.has(q.quizInstanceId));
    }

    /**
     * Check if all quizzes have been completed
     */
    function allQuizzesCompleted() {
        return window.inlineQuizzes.every(q => quizState.completedQuizzes.has(q.quizInstanceId));
    }

    // ============================================
    // VIDEO EVENT LISTENERS
    // ============================================

    if (videoElement && hasQuizzes) {
        
        /**
         * Track playback to detect normal progression vs seeking
         * Fires frequently during playback
         */
        videoElement.addEventListener('timeupdate', function () {
            const currentTime = Math.floor(videoElement.currentTime);

            // Update last valid time for anti-cheat tracking
            if (!quizState.isSeeking) {
                quizState.lastValidTime = currentTime;
            }

            // Check if any quiz should trigger at current playback position
            for (const quiz of window.inlineQuizzes) {
                if (currentTime === quiz.trigger_timestamp && !quizState.completedQuizzes.has(quiz.quizInstanceId)) {
                    console.log(`📍 Quiz triggered at ${currentTime}s:`, quiz.title);
                    videoElement.pause();
                    showQuizModal(quiz);
                    break; // Only show one quiz at a time
                }
            }
        });

        /**
         * ANTI-CHEAT: Detect seeking and prevent skipping incomplete quizzes
         * This fires when user tries to move the progress bar
         */
        videoElement.addEventListener('seeking', function () {
            if (quizState.isModalOpen) {
                // Don't allow seeking while modal is open
                videoElement.currentTime = quizState.lastValidTime;
                return;
            }

            quizState.isSeeking = true;
            
            // Small delay to let currentTime be set to new position
            setTimeout(() => {
                const targetTime = Math.floor(videoElement.currentTime);
                const previousTime = Math.floor(quizState.lastValidTime);
                
                // Check if user is seeking forward (skipping ahead)
                if (targetTime > previousTime) {
                    // Find all incomplete quizzes between current and target position
                    const skippedQuizzes = window.inlineQuizzes.filter(q => 
                        q.trigger_timestamp > previousTime && 
                        q.trigger_timestamp <= targetTime &&
                        !quizState.completedQuizzes.has(q.quizInstanceId)
                    );

                    if (skippedQuizzes.length > 0) {
                        // Sort by timestamp and get the first one
                        const firstSkipped = skippedQuizzes.sort((a, b) => 
                            a.trigger_timestamp - b.trigger_timestamp
                        )[0];

                        console.log(`⛔ Anti-cheat: User tried to skip quiz at ${firstSkipped.trigger_timestamp}s`);

                        // Force video back to the incomplete quiz
                        videoElement.currentTime = firstSkipped.trigger_timestamp;
                        videoElement.pause();
                        quizState.lastValidTime = firstSkipped.trigger_timestamp;

                        // Show alert
                        alert('⛔ Bạn phải trả lời câu hỏi ở giây ' + firstSkipped.trigger_timestamp + ' trước khi xem tiếp!');

                        // Show quiz modal
                        showQuizModal(firstSkipped);
                    }
                }

                quizState.isSeeking = false;
            }, 50);
        });

        /**
         * COMPLETION CHECK: When video ends, ensure all quizzes are completed
         * This prevents marking lesson as complete if quizzes are skipped
         */
        videoElement.addEventListener('ended', function () {
            console.log('🎬 Video ended');
            console.log('Completed quizzes:', Array.from(quizState.completedQuizzes));

            if (!allQuizzesCompleted()) {
                const firstIncomplete = getFirstIncompleteQuiz();
                
                console.log('⛔ Video end: Incomplete quiz found at', firstIncomplete.trigger_timestamp);

                // Show alert
                alert('⛔ Bạn phải hoàn thành các câu hỏi trong video mới được kết thúc bài học.\n\nCâu hỏi chưa làm ở giây: ' + firstIncomplete.trigger_timestamp);

                // Rewind to the incomplete quiz
                videoElement.currentTime = firstIncomplete.trigger_timestamp;
                videoElement.pause();
                quizState.lastValidTime = firstIncomplete.trigger_timestamp;

                // Show quiz modal after a brief delay
                setTimeout(() => {
                    showQuizModal(firstIncomplete);
                }, 200);
            } else {
                console.log('✓ All quizzes completed - lesson can be marked as complete');
            }
        });
    }

    // ============================================
    // MODAL AND UI FUNCTIONS
    // ============================================

    /**
     * Display quiz modal with questions and answer options
     */
    function showQuizModal(quiz) {
        quizState.currentQuiz = quiz;
        quizState.isModalOpen = true;

        console.log('📋 Showing quiz modal:', quiz);
        console.log('Quiz Questions:', quiz.questions);

        // Set quiz title
        quizTitle.textContent = quiz.title || 'Câu hỏi';

        // Load and display first question with answers
        if (quiz.questions && quiz.questions.length > 0) {
            const question = quiz.questions[0];

            console.log('Question details:', question);
            console.log('Answers:', question.answers);

            // Display question text
            questionText.textContent = question.question_text || question.title || 'Câu hỏi';

            // Clear previous answers
            answerContainer.innerHTML = '';

            const createChoiceButton = (answer, idx, isChecked = false, inputType = 'radio', inputName = 'answer_id') => {
                const wrapper = document.createElement('label');
                wrapper.className = 'flex items-center gap-3 p-4 bg-gray-50 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition cursor-pointer';

                const input = document.createElement('input');
                input.type = inputType;
                input.name = inputName;
                input.value = answer.id;
                input.checked = isChecked;
                input.className = 'w-5 h-5';

                const labels = ['A', 'B', 'C', 'D', 'E', 'F'];
                const label = labels[idx] || String.fromCharCode(65 + idx);
                const text = document.createElement('span');
                text.className = 'font-semibold text-gray-900';
                text.textContent = `${label}. ${answer.answer_text || answer.text || `Đáp án ${idx + 1}`}`;

                wrapper.appendChild(input);
                wrapper.appendChild(text);
                return wrapper;
            };

            const createSubmitButton = (handler) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'w-full mt-4 p-4 text-center bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition';
                button.textContent = 'Gửi Câu Trả Lời';
                button.onclick = handler;
                return button;
            };

            if (question.question_type === 'short_answer') {
                const input = document.createElement('textarea');
                input.id = 'shortAnswerInput';
                input.rows = 4;
                input.placeholder = 'Nhập câu trả lời của bạn...';
                input.className = 'w-full p-4 bg-gray-50 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-gray-900';
                answerContainer.appendChild(input);
                answerContainer.appendChild(createSubmitButton(() => submitAnswer(null, quiz.id, question.id, input.value)));
            } else if (question.question_type === 'multiple_choice') {
                if (question.answers && question.answers.length > 0) {
                    const form = document.createElement('div');
                    form.className = 'space-y-3';
                    question.answers.forEach((answer, idx) => {
                        form.appendChild(createChoiceButton(answer, idx, false, 'checkbox', 'answer_ids'));
                    });
                    answerContainer.appendChild(form);
                    answerContainer.appendChild(createSubmitButton(() => {
                        const selected = Array.from(answerContainer.querySelectorAll('input[name="answer_ids"]:checked')).map(input => parseInt(input.value));
                        submitAnswer(null, quiz.id, question.id, null, selected);
                    }));
                } else {
                    answerContainer.innerHTML = '<p class="text-red-600 font-semibold">Lỗi: Không tìm thấy đáp án cho câu hỏi này!</p>';
                }
            } else if (question.question_type === 'true_false') {
                if (question.answers && question.answers.length > 0) {
                    const trueAnswer = question.answers.find(answer => answer.answer_text === 'Đúng') || question.answers[0];
                    const falseAnswer = question.answers.find(answer => answer.answer_text === 'Sai') || question.answers[1];

                    const wrapper = document.createElement('div');
                    wrapper.className = 'space-y-3';
                    if (trueAnswer) wrapper.appendChild(createChoiceButton(trueAnswer, 0, false, 'radio', 'answer_id'));
                    if (falseAnswer) wrapper.appendChild(createChoiceButton(falseAnswer, 1, false, 'radio', 'answer_id'));
                    answerContainer.appendChild(wrapper);
                    answerContainer.appendChild(createSubmitButton(() => {
                        const selected = answerContainer.querySelector('input[name="answer_id"]:checked');
                        submitAnswer(selected ? parseInt(selected.value) : null, quiz.id, question.id);
                    }));
                } else {
                    answerContainer.innerHTML = '<p class="text-red-600 font-semibold">Lỗi: Không tìm thấy đáp án cho câu hỏi này!</p>';
                }
            } else {
                if (question.answers && question.answers.length > 0) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'space-y-3';
                    question.answers.forEach((answer, idx) => {
                        wrapper.appendChild(createChoiceButton(answer, idx, false, 'radio', 'answer_id'));
                    });
                    answerContainer.appendChild(wrapper);
                    answerContainer.appendChild(createSubmitButton(() => {
                        const selected = answerContainer.querySelector('input[name="answer_id"]:checked');
                        submitAnswer(selected ? parseInt(selected.value) : null, quiz.id, question.id);
                    }));
                } else {
                    answerContainer.innerHTML = '<p class="text-red-600 font-semibold">Lỗi: Không tìm thấy đáp án cho câu hỏi này!</p>';
                }
            }

            // Reset message states
            hideErrorMessage();
            hideSuccessMessage();
            loadingState.classList.add('hidden');
        } else {
            console.warn('⚠️ No questions found in quiz:', quiz);
            answerContainer.innerHTML = '<p class="text-red-600 font-semibold">Lỗi: Không tìm thấy câu hỏi!</p>';
        }

        // Show modal
        quizModal.classList.remove('hidden');
    }

    /**
     * Hide quiz modal
     */
    function hideQuizModal() {
        quizModal.classList.add('hidden');
        quizState.isModalOpen = false;
        quizState.currentQuiz = null;
    }

    /**
     * Display error message in modal
     */
    function showErrorMessage(message = '') {
        errorText.textContent = message;
        errorMessage.classList.remove('hidden');
    }

    /**
     * Hide error message
     */
    function hideErrorMessage() {
        errorMessage.classList.add('hidden');
    }

    /**
     * Hide success message
     */
    function hideSuccessMessage() {
        successMessage.classList.add('hidden');
    }

    // ============================================
    // QUIZ SUBMISSION (AJAX)
    // ============================================

    /**
     * Submit user's answer to server for validation
     */
    async function submitAnswer(answerId, quizId, questionId, shortAnswerText = null, multipleChoiceAnswerIds = []) {
        console.log('📤 Submitting answer:', { answerId, quizId, questionId, shortAnswerText, multipleChoiceAnswerIds });

        // Show loading state
        loadingState.classList.remove('hidden');
        hideErrorMessage();
        hideSuccessMessage();

        // Disable all answer buttons
            const controls = answerContainer.querySelectorAll('input, textarea, button');
            controls.forEach(control => control.disabled = true);

        try {
            // Send AJAX request to validate answer
            const response = await fetch('/api/quizzes/check-answer', {
                method: 'POST',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    quiz_id: quizId,
                    question_id: questionId,
                    answer_id: answerId,
                    text: shortAnswerText,
                    answer_ids: multipleChoiceAnswerIds,
                }),
            });

            const data = await response.json();

            if (data.success) {
                // Answer is CORRECT
                console.log('✓ Answer correct!');

                loadingState.classList.add('hidden');
                successMessage.classList.remove('hidden');

                // Mark this specific quiz instance as completed
                quizState.completedQuizzes.add(quizState.currentQuiz.quizInstanceId);

                // Resume video after 2 seconds
                setTimeout(() => {
                    hideQuizModal();
                    if (videoElement) {
                        videoElement.play();
                    }
                }, 2000);
            } else {
                // Answer is INCORRECT
                console.log('✗ Answer incorrect');

                loadingState.classList.add('hidden');
                showErrorMessage(data.message || 'Trả lời sai. Vui lòng thử lại.');

                // Re-enable answer buttons for retry
                controls.forEach(control => control.disabled = false);
            }
        } catch (error) {
            console.error('❌ Error submitting answer:', error);
            loadingState.classList.add('hidden');
            showErrorMessage('Có lỗi xảy ra. Vui lòng thử lại.');
            controls.forEach(control => control.disabled = false);
        }
    }

    // ============================================
    // MODAL INTERACTION
    // ============================================

    /**
     * Close modal when clicking outside (only if quiz is completed)
     */
    quizModal.addEventListener('click', function (e) {
        if (e.target === quizModal && quizState.currentQuiz && quizState.completedQuizzes.has(quizState.currentQuiz.id)) {
            hideQuizModal();
            if (videoElement) {
                videoElement.play();
            }
        }
    });

    console.log('✅ Video quiz system initialized');
</script>
@endsection
