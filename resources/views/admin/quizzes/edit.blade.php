@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('lessons.show', $lesson->id) }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Quay lại Bài Học
            </a>
            <h1 class="text-4xl font-bold text-gray-900">Chỉnh Sửa Bài Kiểm Tra</h1>
            <p class="text-gray-600 mt-2">{{ $quiz->title }}</p>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                ✓ {{ session('success') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-red-700 font-semibold mb-2">Có lỗi xảy ra:</p>
                <ul class="text-red-600 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left: Quiz Settings -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">⚙️ Cài Đặt Bài Kiểm Tra</h2>

                    <form action="{{ route('admin.quizzes.update', [$lesson, $quiz]) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <!-- Tên -->
                        <div>
                            <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">
                                Tên Bài Kiểm Tra
                            </label>
                            <input 
                                type="text" 
                                id="title" 
                                name="title" 
                                value="{{ old('title', $quiz->title) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                required
                            >
                        </div>

                        <!-- Mô Tả -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">
                                Mô Tả
                            </label>
                            <textarea 
                                id="description" 
                                name="description" 
                                rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >{{ old('description', $quiz->description) }}</textarea>
                        </div>

                        <!-- Thời Gian -->
                        <div>
                            <label for="time_limit" class="block text-sm font-semibold text-gray-700 mb-1">
                                Giới Hạn Thời Gian (Phút)
                            </label>
                            <input 
                                type="number" 
                                id="time_limit" 
                                name="time_limit" 
                                value="{{ old('time_limit', $quiz->time_limit) }}"
                                min="1"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                        </div>

                        <!-- Inline Quiz Checkbox -->
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-3">
                            <label class="flex items-center">
                                <input 
                                    type="checkbox" 
                                    id="is_inline_quiz" 
                                    name="is_inline_quiz" 
                                    value="1"
                                    {{ old('is_inline_quiz', $quiz->is_inline_quiz) ? 'checked' : '' }}
                                    class="w-4 h-4 text-purple-600 rounded focus:ring-2 focus:ring-purple-500"
                                >
                                <span class="ml-2 text-sm font-semibold text-gray-700">
                                    Quiz
                                </span>
                            </label>
                            <p class="text-xs text-gray-600 mt-1 ml-6">Hiển thị trong video</p>
                        </div>

                        <!-- Trigger Timestamp -->
                        <div id="triggerTimestampField" class="{{ old('is_inline_quiz', $quiz->is_inline_quiz) ? '' : 'hidden' }}">
                            <label for="trigger_timestamp" class="block text-sm font-semibold text-gray-700 mb-1">
                                Thời Gian Dừng (Giây)
                            </label>
                            <input 
                                type="text" 
                                id="trigger_timestamp" 
                                name="trigger_timestamp" 
                                value="{{ old('trigger_timestamp', $quiz->trigger_timestamp) }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                {{ old('is_inline_quiz', $quiz->is_inline_quiz) ? 'required' : '' }}
                            >
                            <p class="text-xs text-gray-600 mt-1">Ví dụ: 5 hoặc 5,30,60 (ngăn cách bằng dấu phẩy)</p>
                        </div>

                        <!-- Save Button -->
                        <button 
                            type="submit" 
                            class="w-full bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition"
                        >
                            Lưu
                        </button>
                    </form>

                    <!-- Status & Actions -->
                    <div class="mt-6 pt-6 border-t border-gray-200 space-y-2">
                        <div class="flex items-center gap-2 mb-4">
                            @if($quiz->is_published)
                                <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold">Đã Công Bố</span>
                            @else
                                <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-bold">Chưa Công Bố</span>
                            @endif
                        </div>

                        @if(!$quiz->is_published)
                            <form action="{{ route('admin.quizzes.publish', [$lesson, $quiz]) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 text-white font-bold py-2 rounded-lg hover:bg-green-700 transition text-sm">
                                    Công Bố
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.quizzes.unpublish', [$lesson, $quiz]) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-orange-600 text-white font-bold py-2 rounded-lg hover:bg-orange-700 transition text-sm">
                                    Ẩn
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('admin.quizzes.destroy', [$lesson, $quiz]) }}" method="POST" onsubmit="return confirm('Xóa bài kiểm tra này?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white font-bold py-2 rounded-lg hover:bg-red-700 transition text-sm">
                                Xóa Bài Kiểm Tra
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right: Questions List -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Câu Hỏi ({{ $questions->count() }})</h2>
                        <a 
                            href="{{ route('admin.questions.create', [$lesson, $quiz]) }}"
                            class="bg-green-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-700 transition text-sm"
                        >
                            Thêm Câu Hỏi
                        </a>
                    </div>

                    @if($questions->count() > 0)
                        <div class="space-y-3" id="questions-list">
                            @foreach($questions as $index => $question)
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 question-item flex items-start gap-4 cursor-move hover:bg-gray-100 transition" 
                                     draggable="true" 
                                     data-question-id="{{ $question->id }}"
                                     data-order="{{ $index }}">
                                    
                                    <!-- Drag Handle -->
                                    <div class="flex-shrink-0 pt-1 text-gray-400 hover:text-gray-600 drag-handle">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M8 5a2 2 0 11-4 0 2 2 0 014 0zM8 15a2 2 0 11-4 0 2 2 0 014 0zm4-6a2 2 0 11-4 0 2 2 0 014 0zm4 0a2 2 0 11-4 0 2 2 0 014 0zm-4 6a2 2 0 11-4 0 2 2 0 014 0zm4 0a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                    </div>

                                    <div class="flex items-start justify-between flex-1">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3">
                                                <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-600 font-bold text-sm question-index">
                                                    {{ $index + 1 }}
                                                </span>
                                                <div>
                                                    <p class="font-semibold text-gray-900">{{ $question->question_text }}</p>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        Loại: <span class="font-mono bg-gray-200 px-2 py-0.5 rounded">{{ $question->question_type }}</span>
                                                        • Điểm: <span class="font-bold text-blue-600">{{ $question->points }}</span>
                                                        • Câu trả lời: {{ $question->answers->count() }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex gap-2 flex-shrink-0">
                                            <a 
                                                href="{{ route('admin.questions.edit', [$lesson, $quiz, $question]) }}"
                                                class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition"
                                            >
                                                Sửa
                                            </a>
                                            <form 
                                                action="{{ route('admin.questions.destroy', [$lesson, $quiz, $question]) }}" 
                                                method="POST" 
                                                style="display: inline;"
                                                onsubmit="return confirm('Xóa câu hỏi này?');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 transition">
                                                    Xóa
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Reorder Note -->
                        <p class="text-gray-500 text-sm mt-4 p-3 bg-green-50 rounded-lg border border-green-200">
                            ✓ Kéo câu hỏi để sắp xếp lại thứ tự (câu 1 sẽ xuất hiện ở mốc thời gian thứ nhất, v.v.)
                        </p>
                    @else
                        <div class="text-center py-12">
                            <p class="text-gray-500 mb-4">Chưa có câu hỏi nào</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle trigger_timestamp field based on is_inline_quiz checkbox
    const inlineQuizCheckbox = document.getElementById('is_inline_quiz');
    const triggerTimestampField = document.getElementById('triggerTimestampField');
    const triggerTimestampInput = document.getElementById('trigger_timestamp');

    function toggleTriggerTimestampField() {
        if (inlineQuizCheckbox.checked) {
            triggerTimestampField.classList.remove('hidden');
            triggerTimestampInput.required = true;
        } else {
            triggerTimestampField.classList.add('hidden');
            triggerTimestampInput.required = false;
        }
    }

    // Listen to checkbox changes
    inlineQuizCheckbox.addEventListener('change', toggleTriggerTimestampField);

    // Placeholder for future drag-to-reorder functionality
    // This will be implemented using Sortable.js or similar library

    // ============================================
    // DRAG AND DROP REORDERING
    // ============================================
    const questionsList = document.getElementById('questions-list');
    if (questionsList) {
        let draggedElement = null;

        questionsList.addEventListener('dragstart', (e) => {
            draggedElement = e.target.closest('.question-item');
            draggedElement.style.opacity = '0.5';
            draggedElement.style.backgroundColor = '#d1d5db';
        });

        questionsList.addEventListener('dragend', (e) => {
            draggedElement.style.opacity = '1';
            draggedElement.style.backgroundColor = '';
            draggedElement = null;
        });

        questionsList.addEventListener('dragover', (e) => {
            e.preventDefault();
            const item = e.target.closest('.question-item');
            if (item && item !== draggedElement) {
                const rect = item.getBoundingClientRect();
                const midpoint = rect.top + rect.height / 2;
                
                if (e.clientY < midpoint) {
                    item.parentNode.insertBefore(draggedElement, item);
                } else {
                    item.parentNode.insertBefore(draggedElement, item.nextSibling);
                }
            }
        });

        questionsList.addEventListener('drop', async (e) => {
            e.preventDefault();
            
            // Collect new order
            const newOrder = [];
            document.querySelectorAll('.question-item').forEach((item, index) => {
                const questionId = item.dataset.questionId;
                const questionIndexElement = item.querySelector('.question-index');
                
                newOrder.push({
                    id: questionId,
                    order: index + 1
                });
                
                // Update display index
                if (questionIndexElement) {
                    questionIndexElement.textContent = index + 1;
                }
            });

            // Send order to server
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                const response = await fetch('{{ route("admin.quizzes.reorder-questions", [$lesson, $quiz]) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ questions: newOrder }),
                });

                const data = await response.json();
                if (data.success) {
                    console.log('✓ Questions reordered successfully');
                } else {
                    alert('Lỗi: ' + (data.message || 'Không thể cập nhật thứ tự'));
                }
            } catch (error) {
                console.error('Error reordering questions:', error);
                alert('Có lỗi xảy ra khi sắp xếp lại câu hỏi');
            }
        });
    }
</script>
@endsection
