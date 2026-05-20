@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('lessons.show', $lesson->id) }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Quay lại bài học
            </a>
            <h1 class="text-4xl font-bold text-gray-900">{{ $quiz->title }}</h1>
            <p class="text-gray-600 mt-2">Bài{{ $lesson->order ?? '' }}: {{ $lesson->title }}</p>
        </div>

        <!-- Alert Messages -->
        @if (session('error'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
                ❌ {{ session('error') }}
            </div>
        @endif

        @if (session('info'))
            <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg text-blue-800">
                ℹ️ {{ session('info') }}
            </div>
        @endif

        <div class="space-y-6">
            <!-- Quiz Description -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Mô tả</h2>
                <p class="text-gray-700 whitespace-pre-line leading-relaxed">
                    {{ $quiz->description ?? 'Không có mô tả cho bài kiểm tra này.' }}
                </p>
            </div>

            <!-- Quiz Attempt Form -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Làm bài</h2>

                @php
                    $latestCompletedAttempt = $userAttempts->firstWhere('submitted_at');
                @endphp

                @if($latestCompletedAttempt)
                    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                        <p class="font-semibold">Đã nộp bài</p>
                        <p class="mt-1">Điểm: {{ number_format(($latestCompletedAttempt->score ?? 0) / 10, 1) }}/10</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('quizzes.result', [$quiz, $latestCompletedAttempt]) }}" class="inline-flex items-center justify-center rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 transition">
                            Xem kết quả
                        </a>
                        <form action="{{ route('quizzes.start', $quiz) }}" method="POST" class="inline-flex">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center rounded-md border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-100 transition">
                                Làm lại bài
                            </button>
                        </form>
                    </div>
                @else
                    <form action="{{ route('quizzes.start', $quiz) }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 transition">
                            Bắt đầu làm bài
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
