@extends('layouts.app')

@section('title', 'Thêm Bài học mới - E-Learning')

@section('content')
<div class="py-12 bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Thêm Bài học Mới</h1>
            <p class="text-gray-600">Tạo một bài học video mới cho khóa học của bạn</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-8 py-6">
                <!-- Error Messages -->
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

                <!-- Success Message -->
                @if (session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-sm font-semibold text-green-800">✓ {{ session('success') }}</p>
                    </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('admin.lessons.store') }}" enctype="multipart/form-data" class="space-y-6" id="lesson-form">
                    @csrf

                    <!-- Course Selection -->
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
                                    {{ (old('course_id') ?? $selectedCourseId) == $course->id ? 'selected' : '' }}
                                >
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Title Field -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tên Bài học <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="VD: Giới thiệu khóa học"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror"
                            required
                        >
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Content Field -->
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
                        >{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-xs mt-1">Nếu không có video, hãy nhập nội dung lý thuyết ở đây.</p>
                    </div>

                    <!-- Order Field -->
                    <div>
                        <label for="order" class="block text-sm font-semibold text-gray-700 mb-2">
                            Thứ tự Bài học (không bắt buộc)
                        </label>
                        <input 
                            type="number" 
                            id="order" 
                            name="order"
                            value="{{ old('order') }}"
                            placeholder="Để trống để tự động tính toán"
                            min="1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('order') border-red-500 @enderror"
                        >
                        @error('order')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-xs mt-1">Nếu để trống, bài học sẽ được đặt ở vị trí cuối cùng</p>
                    </div>

                    <!-- Video Upload -->
                    <div>
                        <label for="video" class="block text-sm font-semibold text-gray-700 mb-2">
                            Upload Video <span class="text-red-500">*</span>
                        </label>

                        <!-- Video Input -->
                        <input 
                            type="file" 
                            id="video" 
                            name="video"
                            accept="video/mp4,video/x-msvideo,.mp4,.avi"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('video') border-red-500 @enderror"
                            onchange="handleVideoSelect(event)"
                        >

                        <!-- Validation Error Message -->
                        @error('video')
                            <div class="mt-2 p-3 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-red-600 text-sm font-semibold">❌ Lỗi file video:</p>
                                <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
                            </div>
                        @enderror

                        <!-- Guidelines -->
                        <p class="text-gray-500 text-xs mt-2">
                            📁 Định dạng: MP4, AVI | 🎬 Tối đa 512MB | ⚡ Sẽ được nén tự động trên Cloudinary
                        </p>

                        <!-- Video Info Display -->
                        <div id="video-info" class="mt-4 hidden">
                            <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-sm font-semibold text-blue-900">📹 Thông tin video:</p>
                                <p class="text-sm text-blue-800 mt-1">
                                    Tên: <span id="video-name" class="font-medium"></span>
                                </p>
                                <p class="text-sm text-blue-800">
                                    Kích thước: <span id="video-size" class="font-medium"></span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Loading State -->
                    <div id="upload-status" class="hidden p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-center">
                            <svg class="animate-spin h-5 w-5 text-yellow-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm font-semibold text-yellow-800">Đang tải video lên Cloudinary... Vui lòng chờ, quá trình này có thể mất 1-2 phút.</span>
                        </div>
                        <p class="text-xs text-yellow-700 mt-2">💡 Video đang được nén và tối ưu hóa cho streaming</p>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center gap-4 pt-4 border-t border-gray-200">
                        <button 
                            type="submit" 
                            id="submit-btn"
                            class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold py-2 px-4 rounded-lg hover:from-blue-700 hover:to-blue-800 transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            ✓ Tạo Bài học
                        </button>
                        <a 
                            href="{{ route('courses.index') }}"
                            class="flex-1 text-center bg-gray-100 text-gray-700 font-semibold py-2 px-4 rounded-lg hover:bg-gray-200 transition duration-200"
                        >
                            ✕ Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Box -->
        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <h3 class="font-semibold text-blue-900 mb-2">💡 Hướng dẫn:</h3>
            <ul class="text-sm text-blue-800 space-y-1 list-disc list-inside">
                <li>Các trường có dấu <span class="text-red-500">*</span> là bắt buộc</li>
                <li>Video sẽ được tải lên Cloudinary (cloud storage), không lưu trữ cục bộ</li>
                <li>Video sẽ được nén tự động để tiết kiệm dung lượng</li>
                <li>Sau khi tạo, bài học sẽ xuất hiện trong khóa học</li>
                <li>Quá trình tải lên có thể mất 1-2 phút tùy theo kích thước video</li>
            </ul>
        </div>
    </div>
</div>

<script>
    const form = document.getElementById('lesson-form');
    const uploadStatus = document.getElementById('upload-status');
    const submitBtn = document.getElementById('submit-btn');

    // Handle video file selection
    function handleVideoSelect(event) {
        const file = event.target.files[0];
        const videoInfo = document.getElementById('video-info');
        
        if (file) {
            const fileName = file.name;
            const fileSize = (file.size / (1024 * 1024)).toFixed(2); // Convert to MB
            
            document.getElementById('video-name').textContent = fileName;
            document.getElementById('video-size').textContent = fileSize + ' MB';
            videoInfo.classList.remove('hidden');
        } else {
            videoInfo.classList.add('hidden');
        }
    }

    // Show loading state when form is submitted
    form.addEventListener('submit', function(e) {
        // Show loading indicator only when a video is being uploaded.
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
