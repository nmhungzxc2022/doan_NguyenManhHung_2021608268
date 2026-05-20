@extends('layouts.app')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6 bg-white rounded-lg shadow-lg p-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $quiz->title }}</h1>
                <p class="text-gray-600 text-sm">Sẵn sàng làm bài</p>
            </div>
            @if($timeLimit)
                <div id="timer" class="text-right">
                    <p class="text-gray-600 text-sm">Thời gian còn lại</p>
                    <p id="time-display" class="text-3xl font-bold text-blue-600">{{ $timeLimit }}:00</p>
                </div>
            @endif
        </div>

        <div class="mb-6">
            <p class="text-sm font-semibold text-gray-600">
                Câu hỏi <span id="current-question">1</span> / {{ $questions->count() }}
            </p>
        </div>

        <form action="{{ route('quizzes.submit', [$quiz, $attempt]) }}" method="POST" id="quiz-form" class="space-y-6">
            @csrf

            @foreach($questions as $questionIndex => $question)
                <div class="bg-white rounded-lg shadow-lg p-6 question-card" data-question-id="{{ $question->id }}">
                    <div class="mb-4 pb-4 border-b border-gray-200">
                        <div class="flex items-start justify-between gap-4">
                            <h3 class="text-lg font-bold text-gray-900 flex-1">
                                <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-bold mr-3">
                                    {{ $questionIndex + 1 }}
                                </span>
                                {{ $question->question_text }}
                            </h3>
                            <span class="text-sm font-semibold text-blue-600 bg-blue-50 px-3 py-1 rounded whitespace-nowrap">
                                {{ $question->points }} điểm
                            </span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @if($question->question_type === 'single_choice' || $question->question_type === 'multiple_choice')
                            @foreach($question->answers as $answer)
                                <label class="flex items-start p-3 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 cursor-pointer transition" data-answer-id="{{ $answer->id }}">
                                    @if($question->question_type === 'single_choice')
                                        <input
                                            type="radio"
                                            name="answers[{{ $question->id }}][answer_id]"
                                            value="{{ $answer->id }}"
                                            class="w-5 h-5 mt-0.5 answer-checkbox"
                                            data-question-id="{{ $question->id }}"
                                        >
                                    @else
                                        <input
                                            type="checkbox"
                                            name="answers[{{ $question->id }}][answer_ids][]"
                                            value="{{ $answer->id }}"
                                            class="w-5 h-5 mt-0.5 answer-checkbox"
                                            data-question-id="{{ $question->id }}"
                                        >
                                    @endif
                                    <span class="ml-3 text-gray-700">{{ $answer->answer_text }}</span>
                                </label>
                            @endforeach
                        @elseif($question->question_type === 'true_false')
                            <label class="flex items-center p-3 border-2 border-gray-200 rounded-lg hover:border-green-500 hover:bg-green-50 cursor-pointer transition">
                                <input
                                    type="radio"
                                    name="answers[{{ $question->id }}][answer_id]"
                                    value="1"
                                    class="w-5 h-5 answer-checkbox"
                                    data-question-id="{{ $question->id }}"
                                >
                                <span class="ml-3 text-green-700 font-semibold">✓ Đúng (True)</span>
                            </label>
                            <label class="flex items-center p-3 border-2 border-gray-200 rounded-lg hover:border-red-500 hover:bg-red-50 cursor-pointer transition">
                                <input
                                    type="radio"
                                    name="answers[{{ $question->id }}][answer_id]"
                                    value="0"
                                    class="w-5 h-5 answer-checkbox"
                                    data-question-id="{{ $question->id }}"
                                >
                                <span class="ml-3 text-red-700 font-semibold">✗ Sai (False)</span>
                            </label>
                        @elseif($question->question_type === 'short_answer')
                            <textarea
                                name="answers[{{ $question->id }}][text]"
                                rows="4"
                                placeholder="Nhập câu trả lời của bạn trong ô này..."
                                class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 answer-checkbox"
                                data-question-id="{{ $question->id }}"
                            >{{ $answers->get($question->id)?->short_answer_text ?? '' }}</textarea>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="bg-white rounded-lg shadow-lg p-4 flex justify-end sticky bottom-0">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700 transition"
                    onclick="return confirm('Bạn có chắc chắn muốn nộp bài? Sau khi nộp, không thể sửa được.');"
                >
                    ✓ Nộp Bài
                </button>
            </div>
        </form>
    </div>
</div>

<script>

@if($timeLimit)
function startTimer() {
    let minutes = {{ $timeLimit }};
    let seconds = 0;

    const timerDisplay = document.getElementById('time-display');
    const form = document.getElementById('quiz-form');

    const timer = setInterval(() => {
        if (minutes === 0 && seconds === 0) {
            clearInterval(timer);
            alert('⏰ Hết thời gian! Bài kiểm tra sẽ được nộp tự động.');
            form.submit();
            return;
        }

        if (seconds === 0) {
            minutes--;
            seconds = 59;
        } else {
            seconds--;
        }

        timerDisplay.textContent = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');

        if (minutes === 5 && seconds === 0) {
            timerDisplay.classList.add('text-yellow-600');
        }

        if (minutes === 0) {
            timerDisplay.classList.add('text-red-600', 'animate-pulse');
        }
    }, 1000);
}

startTimer();
@endif

document.getElementById('quiz-form').addEventListener('submit', () => {
    window.removeEventListener('beforeunload', null);
});
</script>
@endsection
