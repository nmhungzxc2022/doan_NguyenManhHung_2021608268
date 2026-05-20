<!-- Unified Question Form - Used by both Create and Edit -->
<form 
    action="{{ isset($question) ? route('admin.questions.update', [$lesson, $quiz, $question]) : route('admin.questions.store', [$lesson, $quiz]) }}" 
    method="POST" 
    class="bg-white rounded-lg shadow-lg p-8 space-y-6"
    @if(isset($question))
        onsubmit="handleFormSubmit(event, '{{ route('admin.quizzes.edit', [$lesson, $quiz]) }}')"
    @endif
>
    @csrf
    @if(isset($question))
        @method('PATCH')
    @endif

    @php
        $trueFalseCorrectValue = null;
        if (isset($question) && ($question->question_type === 'true_false' || $question->question_type === 'single_choice' || $question->question_type === 'multiple_choice')) {
            $correctTrueFalseAnswer = $answers->firstWhere('is_correct', true);
            if ($correctTrueFalseAnswer) {
                $trueFalseCorrectValue = $correctTrueFalseAnswer->answer_text === 'Đúng' ? '1' : '0';
            }
        }
    @endphp

    <!-- Question Text -->
    <div>
        <label for="question_text" class="block text-sm font-semibold text-gray-700 mb-2">
            Nội Dung Câu Hỏi <span class="text-red-500">*</span>
        </label>
        <textarea 
            id="question_text" 
            name="question_text" 
            rows="4"
            placeholder="Nhập nội dung câu hỏi..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('question_text') border-red-500 @enderror"
            required
        >{{ old('question_text', isset($question) ? $question->question_text : '') }}</textarea>
        @error('question_text')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Question Type -->
    <div>
        <label for="question_type" class="block text-sm font-semibold text-gray-700 mb-2">
            Loại Câu Hỏi <span class="text-red-500">*</span>
        </label>
        <select 
            id="question_type" 
            name="question_type" 
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('question_type') border-red-500 @enderror"
            required
            onchange="updateAnswerForm(this.value)"
        >
            <option value="">-- Chọn loại --</option>
            <option value="single_choice" {{ old('question_type', isset($question) ? $question->question_type : '') === 'single_choice' ? 'selected' : '' }}>Trắc Nghiệm - Một Đáp Án</option>
            <option value="multiple_choice" {{ old('question_type', isset($question) ? $question->question_type : '') === 'multiple_choice' ? 'selected' : '' }}>Trắc Nghiệm - Nhiều Đáp Án</option>
            <option value="true_false" {{ old('question_type', isset($question) ? $question->question_type : '') === 'true_false' ? 'selected' : '' }}>Đúng/Sai</option>
            <option value="short_answer" {{ old('question_type', isset($question) ? $question->question_type : '') === 'short_answer' ? 'selected' : '' }}>Tự Luận Ngắn</option>
        </select>
        @error('question_type')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Points -->
    <div>
        <label for="points" class="block text-sm font-semibold text-gray-700 mb-2">
            Điểm (mặc định: 1)
        </label>
        <input 
            type="number" 
            id="points" 
            name="points" 
            value="{{ old('points', isset($question) ? $question->points : 1) }}"
            min="1"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        >
    </div>

    <!-- Explanation -->
    <div>
        <label for="explanation" class="block text-sm font-semibold text-gray-700 mb-2">
            Giải Thích (Tùy Chọn)
        </label>
        <textarea 
            id="explanation" 
            name="explanation" 
            rows="3"
            placeholder="Nhập giải thích sẽ hiển thị sau khi học sinh nộp bài..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        >{{ old('explanation', isset($question) ? $question->explanation : '') }}</textarea>
    </div>

    <!-- Answers Section -->
    <div id="answers-section">
        <label class="block text-sm font-semibold text-gray-700 mb-4">
            Các Đáp Án <span class="text-red-500">*</span>
        </label>

        <div id="answers-container" class="space-y-3">
            <!-- For True/False -->
            <div id="true-false-answers" class="hidden space-y-3">
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <label class="flex items-center">
                        <input type="radio" name="true_false_correct" value="1" class="w-4 h-4" {{ old('true_false_correct', $trueFalseCorrectValue) === '1' ? 'checked' : '' }}>
                        <span class="ml-3 text-gray-700">Đúng (True)</span>
                    </label>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <label class="flex items-center">
                        <input type="radio" name="true_false_correct" value="0" class="w-4 h-4" {{ old('true_false_correct', $trueFalseCorrectValue) === '0' ? 'checked' : '' }}>
                        <span class="ml-3 text-gray-700">Sai (False)</span>
                    </label>
                </div>
            </div>

            <!-- For Short Answer -->
            <div id="short-answer-section" class="hidden">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <label for="correct_answer_text" class="block text-sm font-semibold text-blue-900 mb-2">
                        Đáp án chính xác <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="correct_answer_text"
                        name="correct_answer_text"
                        value="{{ old('correct_answer_text', isset($question) ? $question->correct_answer_text : '') }}"
                        placeholder="Nhập đáp án chính xác để hệ thống đối chiếu khi học viên trả lời..."
                        class="w-full px-4 py-2 border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    @error('correct_answer_text')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- For Multiple/Single Choice - NEW vs EDIT mode -->
            <!-- If creating new question, show empty inputs -->
            @if(!isset($question) || ($question->question_type !== 'true_false' && $question->question_type !== 'short_answer'))
                <div id="choice-answers">
                    @if(isset($question) && count($answers) > 0)
                        <!-- EDIT MODE: Show existing answers with textareas -->
                        @forelse($answers as $index => $answer)
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 answer-item">
                                <div class="flex items-start gap-3">
                                    <input 
                                        type="checkbox" 
                                        id="answer_correct_{{ $answer->id }}" 
                                        name="answer_correct_{{ $answer->id }}"
                                        value="1"
                                        {{ $answer->is_correct ? 'checked' : '' }}
                                        class="w-4 h-4 mt-1 correct-answer-checkbox"
                                    >
                                    <div class="flex-1">
                                        <label for="answer_text_{{ $answer->id }}" class="block text-sm font-semibold text-gray-700 mb-1">
                                            Đáp án {{ chr(64 + $index + 1) }} {{ $answer->is_correct ? '(Đúng)' : '' }}
                                        </label>
                                        <textarea 
                                            id="answer_text_{{ $answer->id }}" 
                                            name="answer_text_{{ $answer->id }}"
                                            rows="2"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        >{{ $answer->answer_text }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @empty
                        @endforelse
                    @endif

                    <!-- CREATE MODE or when no answers: Show 4 empty input fields -->
                    @if(!isset($question) || count($answers) === 0)
                        @for($i = 1; $i <= 4; $i++)
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 answer-item">
                                <div class="flex items-start gap-3">
                                    <input 
                                        type="checkbox" 
                                        name="answers[{{ $i }}][is_correct]" 
                                        value="1" 
                                        class="w-4 h-4 mt-1 correct-answer-checkbox"
                                        id="answer-correct-{{ $i }}"
                                    >
                                    <div class="flex-1">
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                                            {{ chr(64 + $i) }}
                                        </label>
                                        <input 
                                            type="text" 
                                            name="answers[{{ $i }}][text]" 
                                            placeholder="Nhập đáp án {{ chr(64 + $i) }}..."
                                            value="{{ old('answers.' . $i . '.text') }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded"
                                        >
                                    </div>
                                </div>
                            </div>
                        @endfor
                    @endif
                </div>
            @endif
        </div>

        <p class="text-gray-500 text-sm mt-3">
            Chọn đáp án đúng cho trắc nghiệm; với câu hỏi nhiều đáp án, chọn tất cả đáp án đúng.
        </p>
    </div>

    <!-- Buttons -->
    <div class="flex gap-3 pt-6 border-t border-gray-200">
        <button 
            type="submit" 
            class="bg-blue-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-700 transition"
        >
            {{ isset($question) ? 'Lưu' : 'Tạo Câu Hỏi' }}
        </button>
        <a 
            href="{{ route('admin.quizzes.edit', [$lesson, $quiz]) }}"
            class="bg-gray-300 text-gray-700 font-bold py-2 px-6 rounded-lg hover:bg-gray-400 transition"
        >
            Hủy
        </a>
        @if(isset($question))
            <button
                type="submit"
                name="_action"
                value="delete_question"
                onclick="return confirm('Xóa câu hỏi này?');"
                class="bg-red-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-red-700 transition"
            >
                Xóa
            </button>
        @endif
    </div>
</form>

<script>
function handleFormSubmit(event, redirectUrl) {
    // For edit mode, submit the form and then redirect
    // The browser will naturally redirect, but we'll use this to ensure the redirect happens
    const form = event.target;
    // Let the form submit normally, which will cause a page refresh to the redirect
    // This is the default behavior after PATCH request completes
    return true;
}

function updateAnswerForm(type) {
    const choiceAnswers = document.getElementById('choice-answers');
    const trueFalseAnswers = document.getElementById('true-false-answers');
    const shortAnswerSection = document.getElementById('short-answer-section');
    const shortAnswerCorrect = document.getElementById('short-answer-correct');

    // Hide all
    if (choiceAnswers) choiceAnswers.classList.add('hidden');
    if (trueFalseAnswers) trueFalseAnswers.classList.add('hidden');
    if (shortAnswerSection) shortAnswerSection.classList.add('hidden');
    if (shortAnswerCorrect) shortAnswerCorrect.classList.add('hidden');

    // Show relevant section
    if (type === 'true_false') {
        if (trueFalseAnswers) trueFalseAnswers.classList.remove('hidden');
    } else if (type === 'short_answer') {
        if (shortAnswerSection) shortAnswerSection.classList.remove('hidden');
        if (shortAnswerCorrect) shortAnswerCorrect.classList.remove('hidden');
    } else if (type === 'single_choice' || type === 'multiple_choice') {
        if (choiceAnswers) choiceAnswers.classList.remove('hidden');
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const questionType = document.getElementById('question_type').value;
    if (questionType) {
        updateAnswerForm(questionType);
    }

    // Auto-uncheck other correct answers for single choice
    document.querySelectorAll('.correct-answer-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked && document.getElementById('question_type').value === 'single_choice') {
                document.querySelectorAll('.correct-answer-checkbox').forEach(other => {
                    if (other !== this) other.checked = false;
                });
            }
        });
    });
});
</script>
