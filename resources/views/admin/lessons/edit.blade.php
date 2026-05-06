@extends('layouts.app')

@section('title', 'Chỉnh sửa bài học - E-Learning')

@section('content')
<div class="py-12 bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Chỉnh sửa bài học</h1>
            <p class="text-gray-600">Cập nhật tên, nội dung hoặc thay video mới cho bài học</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-8 py-6">
                @if (session('error'))
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm font-semibold text-red-800">{{ session('error') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <h3 class="text-sm font-semibold text-red-800 mb-2">Có lỗi xảy ra:</h3>
                        <ul class="list-disc list-inside space-y-1 text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.lessons.update', $lesson->id) }}" enctype="multipart/form-data" class="space-y-6" id="lesson-form">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="course_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Chọn Khóa học <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="course_id"
                            name="course_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('course_id') border-red-500 @enderror"
                            required
                        >
                            <option value="">-- Chọn khóa học --</option>
                            @foreach ($courses as $course)
                                <option
                                    value="{{ $course->id }}"
                                    {{ old('course_id', $lesson->course_id) == $course->id ? 'selected' : '' }}
                                >
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tên Bài học <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $lesson->title) }}"
                            placeholder="VD: Giới thiệu khóa học"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror"
                            required
                        >
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">
                            Mô tả / Nội dung lý thuyết
                        </label>
                        <textarea
                            id="content"
                            name="content"
                            rows="8"
                            placeholder="Nhập nội dung cho bài học không có video..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('content') border-red-500 @enderror"
                        >{{ old('content', $lesson->content) }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-xs mt-1">Có thể để trống nếu bài học này là video.</p>
                    </div>

                    <div>
                        <label for="order" class="block text-sm font-semibold text-gray-700 mb-2">
                            Thứ tự Bài học (không bắt buộc)
                        </label>
                        <input
                            type="number"
                            id="order"
                            name="order"
                            value="{{ old('order', $lesson->order) }}"
                            placeholder="Để trống để giữ nguyên thứ tự"
                            min="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('order') border-red-500 @enderror"
                        >
                        @error('order')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="video" class="block text-sm font-semibold text-gray-700 mb-2">
                            Thay Video mới (không bắt buộc)
                        </label>
                        <input
                            type="file"
                            id="video"
                            name="video"
                            accept="video/mp4,video/x-msvideo,.mp4,.avi"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('video') border-red-500 @enderror"
                            onchange="handleVideoSelect(event)"
                        >
                        @error('video')
                            <div class="mt-2 p-3 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-red-600 text-sm font-semibold">❌ Lỗi file video:</p>
                                <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
                            </div>
                        @enderror
                        <p class="text-gray-500 text-xs mt-2">
                            Chỉ tải lên nếu bạn muốn thay video hiện tại.
                        </p>

                        @if($lesson->video_url)
                            <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-sm font-semibold text-blue-900">Video hiện tại</p>
                                <a href="{{ $lesson->video_url }}" target="_blank" rel="noopener noreferrer" class="text-sm text-blue-700 hover:text-blue-900 underline break-all">
                                    {{ $lesson->video_url }}
                                </a>
                            </div>
                        @endif

                        <div id="video-info" class="mt-4 hidden">
                            <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-sm font-semibold text-blue-900">📹 Thông tin video mới:</p>
                                <p class="text-sm text-blue-800 mt-1">Tên: <span id="video-name" class="font-medium"></span></p>
                                <p class="text-sm text-blue-800">Kích thước: <span id="video-size" class="font-medium"></span></p>
                            </div>
                        </div>
                    </div>

                    <div id="upload-status" class="hidden p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-center">
                            <svg class="animate-spin h-5 w-5 text-yellow-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm font-semibold text-yellow-800">Đang tải video lên Cloudinary... Vui lòng chờ.</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-4 border-t border-gray-200">
                        <button
                            type="submit"
                            id="submit-btn"
                            class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold py-2 px-4 rounded-lg hover:from-blue-700 hover:to-blue-800 transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            ✓ Cập nhật bài học
                        </button>
                        <a
                            href="{{ route('lessons.show', $lesson->id) }}"
                            class="flex-1 text-center bg-gray-100 text-gray-700 font-semibold py-2 px-4 rounded-lg hover:bg-gray-200 transition duration-200"
                        >
                            ✕ Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const form = document.getElementById('lesson-form');
    const uploadStatus = document.getElementById('upload-status');
    const submitBtn = document.getElementById('submit-btn');

    function handleVideoSelect(event) {
        const file = event.target.files[0];
        const videoInfo = document.getElementById('video-info');

        if (file) {
            const fileName = file.name;
            const fileSize = (file.size / (1024 * 1024)).toFixed(2);

            document.getElementById('video-name').textContent = fileName;
            document.getElementById('video-size').textContent = fileSize + ' MB';
            videoInfo.classList.remove('hidden');
        } else {
            videoInfo.classList.add('hidden');
        }
    }

    form.addEventListener('submit', function () {
        const videoInput = document.getElementById('video');
        if (videoInput.files.length) {
            uploadStatus.classList.remove('hidden');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '⏳ Đang tải lên...';
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
    });
</script>
@endsection
