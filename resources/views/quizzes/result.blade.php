@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Result Header -->
        <div class="mb-8 text-center">
            @if($attempt->passed)
                <div class="text-6xl mb-4">🎉</div>
                <h1 class="text-4xl font-bold text-green-600 mb-2">Chúc Mừng!</h1>
                <p class="text-xl text-gray-700">Bạn đã đạt bài kiểm tra</p>
            @else
                <div class="text-6xl mb-4">📚</div>
                <h1 class="text-4xl font-bold text-orange-600 mb-2">Chưa Đạt</h1>
                <p class="text-xl text-gray-700">Bạn cần ôn tập thêm để đạt yêu cầu</p>
            @endif
        </div>

        <!-- Score Card -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <!-- Score -->
            <div class="bg-white rounded-lg shadow-lg p-6 text-center border-t-4 @if($attempt->passed) border-green-500 @else border-red-500 @endif">
                <p class="text-gray-600 text-sm mb-2">Điểm Của Bạn</p>
                <p class="text-5xl font-bold @if($attempt->passed) text-green-600 @else text-red-600 @endif">
                    {{ number_format($attempt->score, 1) }}%
                </p>
                <p class="text-gray-600 text-sm mt-2">
                    {{ $attempt->points_earned ?? 0 }} / {{ $attempt->max_points ?? ($questions->sum('points')) }} điểm
                </p>
            </div>

            <!-- Passing Score -->
            <div class="bg-white rounded-lg shadow-lg p-6 text-center border-t-4 border-blue-500">
                <p class="text-gray-600 text-sm mb-2">Điểm Yêu Cầu</p>
                <p class="text-5xl font-bold text-blue-600">{{ $quiz->lesson->passing_score }}%</p>
                <p class="text-gray-600 text-sm mt-2">Để được coi là đạt</p>
            </div>

            <!-- Attempt Info -->
            <div class="bg-white rounded-lg shadow-lg p-6 text-center border-t-4 border-purple-500">
                <p class="text-gray-600 text-sm mb-2">Lần Làm & Thời Gian</p>
                <p class="text-2xl font-bold text-purple-600 mb-2">Lần {{ $attempt->attempt_number }}</p>
                <p class="text-gray-600 text-xs">
                    {{ $attempt->submitted_at?->format('d/m/Y H:i') ?? 'Chưa nộp' }}
                </p>
                @if($attempt->time_taken)
                    <p class="text-gray-600 text-xs mt-1">
                        ⏱️ {{ floor($attempt->time_taken / 60) }}:{{ str_pad($attempt->time_taken % 60, 2, '0', STR_PAD_LEFT) }}
                    </p>
                @endif
            </div>
        </div>

        <!-- Detailed Answers -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">📋 Chi Tiết Câu Trả Lời</h2>

            <div class="space-y-4">
                @foreach($questions as $questionIndex => $question)
                    @php
                        $studentAnswer = $question->studentAnswers
                            ->where('student_quiz_attempt_id', $attempt->id)
                            ->first();
                        $isCorrect = $studentAnswer?->is_correct ?? false;
                    @endphp

                    <div class="border-l-4 @if($isCorrect) border-green-500 bg-green-50 @else border-red-500 bg-red-50 @endif p-4 rounded">
                        <!-- Question -->
                        <div class="mb-3">
                            <div class="flex items-start justify-between">
                                <h4 class="font-bold text-gray-900 flex-1">
                                    <span class="inline-block @if($isCorrect) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif px-3 py-1 rounded-full text-sm font-bold mr-2">
                                        {{ $questionIndex + 1 }}
                                    </span>
                                    {{ $question->question_text }}
                                </h4>
                                <span class="text-sm font-bold">
                                    @if($isCorrect)
                                        <span class="text-green-700">✓ ĐÚNG</span>
                                    @else
                                        <span class="text-red-700">✗ SAI</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <!-- Student Answer -->
                        <div class="mb-3 bg-white p-3 rounded">
                            <p class="text-xs text-gray-600 mb-1">Câu trả lời của bạn:</p>
                            @if($question->question_type === 'single_choice' || $question->question_type === 'multiple_choice')
                                @if($question->question_type === 'multiple_choice')
                                    @php
                                        $selectedAnswers = collect($studentAnswer?->selected_answer_ids ?? [])
                                            ->map(fn ($answerId) => $question->answers->firstWhere('id', (int) $answerId))
                                            ->filter();
                                    @endphp
                                    @if($selectedAnswers->isNotEmpty())
                                        <ul class="space-y-1">
                                            @foreach($selectedAnswers as $selectedAnswer)
                                                <li class="text-gray-900 font-semibold">👉 {{ $selectedAnswer->answer_text }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-gray-500 italic">Không có câu trả lời</p>
                                    @endif
                                @elseif($studentAnswer?->quizAnswer)
                                    <p class="text-gray-900 font-semibold">👉 {{ $studentAnswer->quizAnswer->answer_text }}</p>
                                @else
                                    <p class="text-gray-500 italic">Không có câu trả lời</p>
                                @endif
                            @elseif($question->question_type === 'true_false')
                                @if($studentAnswer?->quiz_answer_id !== null)
                                    <p class="text-gray-900 font-semibold">👉 {{ $studentAnswer->quizAnswer?->answer_text ?? ($studentAnswer->is_correct ? 'Đúng' : 'Sai') }}</p>
                                @else
                                    <p class="text-gray-500 italic">Không có câu trả lời</p>
                                @endif
                            @elseif($question->question_type === 'short_answer')
                                @if($studentAnswer?->short_answer_text)
                                    <p class="text-gray-900 font-semibold">"{{ $studentAnswer->short_answer_text }}"</p>
                                @else
                                    <p class="text-gray-500 italic">Không có câu trả lời</p>
                                @endif
                            @endif
                        </div>

                        <!-- Correct Answer (for multiple choice & true/false) -->
                        @if($question->question_type !== 'short_answer' && !$isCorrect)
                            <div class="mb-3 bg-white p-3 rounded border-l-4 border-green-500">
                                <p class="text-xs text-green-700 mb-1">✓ Câu trả lời đúng:</p>
                                @if($question->question_type === 'true_false')
                                    <p class="text-gray-900 font-semibold">
                                        @php
                                            $correctAnswer = $question->answers->firstWhere('is_correct', true);
                                        @endphp
                                        {{ $correctAnswer?->answer_text === 'Đúng' ? '✓ Đúng' : '✗ Sai' }}
                                    </p>
                                @else
                                    @php
                                        $correctAnswers = $question->answers->where('is_correct', true);
                                    @endphp
                                    <ul class="space-y-1">
                                        @foreach($correctAnswers as $answer)
                                            <li class="text-gray-900">• {{ $answer->answer_text }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endif

                        <!-- Explanation -->
                        @if($question->explanation)
                            <div class="bg-white p-3 rounded border-l-4 border-blue-500">
                                <p class="text-xs text-blue-700 mb-1">💡 Giải thích:</p>
                                <p class="text-gray-900 text-sm">{{ $question->explanation }}</p>
                            </div>
                        @endif

                        <!-- Points -->
                        @if($question->question_type !== 'short_answer')
                            <div class="text-right mt-2">
                                <span class="text-xs font-bold text-gray-600">
                                    @if($isCorrect)
                                        +{{ $question->points }} điểm
                                    @else
                                        0 điểm
                                    @endif
                                </span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <a 
                href="{{ route('quizzes.show', $quiz) }}"
                class="block text-center bg-blue-600 text-white font-semibold py-2.5 px-4 rounded-lg hover:bg-blue-700 transition text-sm"
            >
                ← Về bài kiểm tra
            </a>
            <form action="{{ route('quizzes.start', $quiz) }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-center bg-orange-600 text-white font-semibold py-2.5 px-4 rounded-lg hover:bg-orange-700 transition text-sm">
                    🔄 Làm lại bài kiểm tra
                </button>
            </form>
        </div>

        <!-- Attempt Again -->
        @if(!$attempt->passed && $canReattempt)
            <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-yellow-800 mb-3">
                    ⚠️ Bạn chưa đạt. Hãy xem lại giải thích và cố gắng lần nữa!
                </p>
            </div>
        @endif
    </div>
</div>

<script>
// Disable back button to prevent cheating
history.pushState(null, null, location.href);
window.onpopstate = function() {
    history.pushState(null, null, location.href);
};
</script>
@endsection
