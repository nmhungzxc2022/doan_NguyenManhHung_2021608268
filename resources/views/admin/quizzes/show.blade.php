@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.lessons.edit', $lesson) }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Quay lại
            </a>
            <h1 class="text-4xl font-bold text-gray-900">{{ $quiz->title }}</h1>
            <p class="text-gray-600 mt-2">Bài học: <span class="font-semibold">{{ $lesson->title }}</span></p>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left: Quiz Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Description -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">📖 Mô Tả</h2>
                    <p class="text-gray-700 whitespace-pre-line">
                        {{ $quiz->description ?? 'Không có mô tả' }}
                    </p>
                </div>

                <!-- Questions -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">📋 Câu Hỏi ({{ $questions->count() }})</h2>

                    @if($questions->count() > 0)
                        <div class="space-y-4">
                            @foreach($questions as $index => $question)
                                <div class="border-l-4 border-blue-500 bg-gray-50 p-4 rounded">
                                    <div class="flex items-start justify-between mb-2">
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            {{ $index + 1 }}. {{ $question->question_text }}
                                        </h3>
                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full">
                                            {{ $question->points }} điểm
                                        </span>
                                    </div>

                                    <p class="text-sm text-gray-600 mb-3">
                                        Loại: <span class="font-mono bg-gray-200 px-2 py-0.5 rounded">{{ $question->question_type }}</span>
                                    </p>

                                    <!-- Answers -->
                                    @if($question->answers->count() > 0)
                                        <div class="mt-3 space-y-2">
                                            @foreach($question->answers as $answer)
                                                <div class="flex items-center gap-2">
                                                    @if($answer->is_correct)
                                                        <span class="inline-block w-5 h-5 bg-green-500 rounded-full text-white text-xs font-bold flex items-center justify-center">✓</span>
                                                        <span class="text-green-700 font-semibold">{{ $answer->answer_text }}</span>
                                                    @else
                                                        <span class="inline-block w-5 h-5 bg-gray-300 rounded-full"></span>
                                                        <span class="text-gray-700">{{ $answer->answer_text }}</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <!-- Explanation -->
                                    @if($question->explanation)
                                        <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded">
                                            <p class="text-sm text-yellow-800">
                                                <span class="font-semibold">💡 Giải thích:</span> {{ $question->explanation }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">Chưa có câu hỏi nào</p>
                    @endif
                </div>
            </div>

            <!-- Right: Sidebar -->
            <div class="lg:col-span-1">
                <!-- Quiz Stats -->
                <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">📊 Thông Tin</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Trạng thái:</span>
                            <span class="font-bold">
                                @if($quiz->is_published)
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">✓ Công Bố</span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">⏸️ Nháp</span>
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tổng câu:</span>
                            <span class="font-bold">{{ $quiz->total_questions ?? $questions->count() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Giới hạn thời gian:</span>
                            <span class="font-bold">{{ $quiz->time_limit ? $quiz->time_limit . ' phút' : 'Không giới hạn' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tổng điểm:</span>
                            <span class="font-bold text-blue-600">{{ $questions->sum('points') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">⚙️ Hành Động</h3>
                    <div class="space-y-2">
                        <a 
                            href="{{ route('admin.quizzes.edit', [$lesson, $quiz]) }}"
                            class="block w-full text-center bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition"
                        >
                            ✏️ Chỉnh Sửa
                        </a>
                        @if(!$quiz->is_published)
                            <form action="{{ route('admin.quizzes.publish', [$lesson, $quiz]) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 text-white font-bold py-2 rounded-lg hover:bg-green-700 transition">
                                    ✓ Công Bố
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.quizzes.unpublish', [$lesson, $quiz]) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-orange-600 text-white font-bold py-2 rounded-lg hover:bg-orange-700 transition">
                                    ⏸️ Ẩn
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('admin.quizzes.destroy', [$lesson, $quiz]) }}" method="POST" onsubmit="return confirm('Xóa bài kiểm tra này?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white font-bold py-2 rounded-lg hover:bg-red-700 transition">
                                🗑️ Xóa
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
