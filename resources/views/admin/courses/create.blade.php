@extends('layouts.app')

@section('title', 'Tạo Khóa học mới - E-Learning')

@section('content')
<div class="py-12 bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Tạo Khóa học Mới</h1>
            <p class="text-gray-600">Điền thông tin khóa học của bạn để bắt đầu tạo khóa học</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-8 py-6">
                <!-- Error Messages -->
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
                <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Title Field -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tiêu đề Khóa học <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Ví dụ: Lập trình Python cơ bản"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('title') border-red-500 @enderror"
                            required
                        >
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description Field -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            Mô tả Khóa học <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="description" 
                            name="description"
                            rows="4"
                            placeholder="Mô tả chi tiết về khóa học của bạn. Nêu rõ mục tiêu học tập, nội dung chính, và lợi ích của khóa học..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                            required
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-xs mt-1">Ít nhất 10 ký tự</p>
                    </div>

                    <!-- Price Field -->
                    <div>
                        <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">
                            Giá tiền (VNĐ) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="number" 
                                id="price" 
                                name="price"
                                value="{{ old('price') }}"
                                placeholder="0"
                                min="0"
                                step="100000"
                                class="w-full px-16 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('price') border-red-500 @enderror [&::-webkit-outer-spin-button]:-mr-8 [&::-webkit-inner-spin-button]:-mr-8"
                                required
                            >
                            <span class="absolute right-4 top-2.5 text-gray-600 font-medium pointer-events-none">₫</span>
                        </div>
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Instructor Selection -->
                    <div>
                        <label for="instructor_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Giảng viên <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="instructor_id" 
                            name="instructor_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('instructor_id') border-red-500 @enderror"
                            required
                        >
                            <option value="">-- Chọn giảng viên --</option>
                            @foreach ($instructors as $instructor)
                                <option 
                                    value="{{ $instructor->id }}"
                                    {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}
                                >
                                    {{ $instructor->name }} ({{ $instructor->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('instructor_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Thumbnail Upload -->
                    <div>
                        <label for="thumbnail" class="block text-sm font-semibold text-gray-700 mb-2">
                            Ảnh Thumbnail (không bắt buộc)
                        </label>
                        <div class="relative">
                            <input 
                                type="file" 
                                id="thumbnail" 
                                name="thumbnail"
                                accept="image/jpeg,image/png,image/jpg,image/gif"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('thumbnail') border-red-500 @enderror"
                                onchange="previewImage(event)"
                            >
                            <p class="text-gray-500 text-xs mt-1">Định dạng: JPEG, PNG, JPG, GIF | Tối đa 2MB</p>
                        </div>
                        
                        <!-- Image Preview -->
                        <div id="preview-container" class="mt-4 hidden">
                            <img 
                                id="preview-image" 
                                src="" 
                                alt="Preview"
                                class="w-48 h-32 object-cover rounded-lg border border-gray-300"
                            >
                            <button 
                                type="button" 
                                onclick="clearImage()"
                                class="mt-2 text-sm text-red-600 hover:text-red-800 font-medium"
                            >
                                ✕ Xóa ảnh
                            </button>
                        </div>

                        @error('thumbnail')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status Selection -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                            Trạng thái
                        </label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input 
                                    type="radio" 
                                    name="status" 
                                    value="draft"
                                    {{ old('status') === 'draft' || !old('status') ? 'checked' : '' }}
                                    class="h-4 w-4 text-blue-600"
                                >
                                <span class="ml-2 text-gray-700">Nháp (Draft)</span>
                            </label>
                            <label class="flex items-center">
                                <input 
                                    type="radio" 
                                    name="status" 
                                    value="published"
                                    {{ old('status') === 'published' ? 'checked' : '' }}
                                    class="h-4 w-4 text-blue-600"
                                >
                                <span class="ml-2 text-gray-700">Công khai (Published)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center gap-4 pt-4 border-t border-gray-200">
                        <button 
                            type="submit" 
                            class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold py-2 px-4 rounded-lg hover:from-blue-700 hover:to-blue-800 transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            ✓ Tạo Khóa học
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
            <h3 class="font-semibold text-blue-900 mb-2">💡 Ghi chú:</h3>
            <ul class="text-sm text-blue-800 space-y-1 list-disc list-inside">
                <li>Các trường có dấu <span class="text-red-500">*</span> là bắt buộc</li>
                <li>Ảnh thumbnail sẽ được hiển thị trên trang khóa học</li>
                <li>Chọn "Nháp" nếu bạn chưa sẵn sàng công khai khóa học</li>
                <li>Sau khi tạo, bạn có thể thêm bài học vào khóa học</li>
            </ul>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    function clearImage() {
        const fileInput = document.getElementById('thumbnail');
        const previewContainer = document.getElementById('preview-container');
        fileInput.value = '';
        previewContainer.classList.add('hidden');
    }
</script>
@endsection
