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
            <h1 class="text-4xl font-bold text-gray-900">Tạo Bài Kiểm Tra</h1>
            <p class="text-gray-600 mt-2">Cho bài học: <span class="font-semibold">{{ $lesson->title }}</span></p>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-red-700 font-semibold mb-2">❌ Có lỗi xảy ra:</p>
                <ul class="text-red-600 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <form action="{{ route('admin.quizzes.store', $lesson) }}" method="POST" class="space-y-6">
                @csrf

                <!-- Tên Bài Kiểm Tra -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                        📝 Tên Bài Kiểm Tra <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="title" 
                        name="title" 
                        value="{{ old('title') }}"
                        placeholder="Ví dụ: Kiểm Tra Chương 1"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror"
                        required
                    >
                    @error('title')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mô Tả -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                        📖 Mô Tả (Tùy Chọn)
                    </label>
                    <textarea 
                        id="description" 
                        name="description" 
                        rows="4"
                        placeholder="Nhập mô tả chi tiết về bài kiểm tra..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Giới Hạn Thời Gian -->
                <div>
                    <label for="time_limit" class="block text-sm font-semibold text-gray-700 mb-2">
                        ⏱️ Giới Hạn Thời Gian (Phút, Tùy Chọn)
                    </label>
                    <input 
                        type="number" 
                        id="time_limit" 
                        name="time_limit" 
                        value="{{ old('time_limit') }}"
                        placeholder="Ví dụ: 30 (để trống = không giới hạn)"
                        min="1"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('time_limit') border-red-500 @enderror"
                    >
                    <p class="text-gray-500 text-sm mt-1">💡 Không nhập = sinh viên có thể làm bài không giới hạn thời gian</p>
                    @error('time_limit')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Inline Video Quiz Settings -->
                <div class="bg-purple-50 border-2 border-purple-200 rounded-lg p-6">
                    <h3 class="text-lg font-bold text-purple-900 mb-4">🎬 Cài Đặt Quiz Nội Tuyến (Tùy Chọn)</h3>
                    
                    <!-- Enable Inline Quiz Checkbox -->
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input 
                                type="checkbox" 
                                id="is_inline_quiz" 
                                name="is_inline_quiz" 
                                value="1"
                                {{ old('is_inline_quiz') ? 'checked' : '' }}
                                class="w-4 h-4 text-purple-600 rounded focus:ring-2 focus:ring-purple-500"
                            >
                            <span class="ml-3 text-sm font-semibold text-gray-700">
                                ✓ Hiển thị Quiz bên trong Video (Quiz Tương Tác)
                            </span>
                        </label>
                        <p class="text-gray-600 text-sm mt-2 ml-7">
                            💡 Khi bật, video sẽ tự động dừng ở thời điểm chỉ định và hiển thị câu hỏi dạng Modal
                        </p>
                    </div>

                    <!-- Trigger Timestamp -->
                    <div id="triggerTimestampField" class="hidden">
                        <label for="trigger_timestamp" class="block text-sm font-semibold text-gray-700 mb-2">
                            ⏱️ Thời Gian Dừng Video (Giây) <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="number" 
                            id="trigger_timestamp" 
                            name="trigger_timestamp" 
                            value="{{ old('trigger_timestamp') }}"
                            placeholder="Ví dụ: 120 (dừng ở giây thứ 120)"
                            min="0"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('trigger_timestamp') border-red-500 @enderror"
                        >
                        <p class="text-gray-600 text-sm mt-1">
                            Nhập thời gian (tính bằng giây) khi video sẽ tự động dừng để hiển thị câu hỏi.
                        </p>
                        @error('trigger_timestamp')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-6 border-t border-gray-200">
                    <button 
                        type="submit" 
                        class="bg-blue-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-700 transition"
                    >
                        ✓ Tạo Bài Kiểm Tra
                    </button>
                    <a 
                        href="{{ route('admin.lessons.edit', $lesson) }}"
                        class="bg-gray-300 text-gray-700 font-bold py-2 px-6 rounded-lg hover:bg-gray-400 transition"
                    >
                        Hủy
                    </a>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <p class="text-blue-800 text-sm">
                <span class="font-semibold">ℹ️ Lưu ý:</span> Sau khi tạo bài kiểm tra, bạn sẽ có thể thêm các câu hỏi và tùy chọn trả lời.
            </p>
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

    // Initial state
    toggleTriggerTimestampField();

    // Listen to checkbox changes
    inlineQuizCheckbox.addEventListener('change', toggleTriggerTimestampField);
</script>
@endsection
