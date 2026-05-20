@extends('layouts.app')

@section('title', 'Sửa Bài Tập Tự Luận - E-Learning')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2">
                <li>
                    <a href="{{ route('courses.index') }}" class="text-blue-600 hover:text-blue-800">Khóa học</a>
                </li>
                <li class="text-gray-400">/</li>
                <li>
                    <a href="{{ route('courses.show', $lesson->course->id) }}" class="text-blue-600 hover:text-blue-800">
                        {{ $lesson->course->title }}
                    </a>
                </li>
                <li class="text-gray-400">/</li>
                <li>
                    <a href="{{ route('lessons.show', $lesson->id) }}" class="text-blue-600 hover:text-blue-800">
                        {{ $lesson->title }}
                    </a>
                </li>
                <li class="text-gray-400">/</li>
                <li class="text-gray-600">Sửa Bài Tập Tự Luận</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900">Sửa Bài Tập Tự Luận</h1>
            <p class="text-gray-600 mt-2">
                Bài học: <span class="font-semibold">{{ $lesson->title }}</span>
            </p>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow-lg">
            <div class="p-8">
                <form action="{{ route('admin.assignments.update', [$lesson->id, $assignment->id]) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Title Field -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-900 mb-2">
                            Tiêu đề bài tập <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            class="block w-full rounded-lg border-gray-300 border shadow-sm px-4 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-blue-500 focus:outline-none"
                            placeholder="Nhập tiêu đề bài tập..."
                            value="{{ old('title', $assignment->title) }}"
                            required
                        >
                        @error('title')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description Field -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">
                            Nội dung đề bài <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="10"
                            class="block w-full rounded-lg border-gray-300 border shadow-sm px-4 py-2 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-blue-500 focus:outline-none font-mono text-sm"
                            placeholder="Nhập nội dung đề bài (hỗ trợ HTML)..."
                            required
                        >{{ old('description', $assignment->description) }}</textarea>
                        <p class="text-xs text-gray-500 mt-2">
                            💡 Bạn có thể sử dụng HTML để định dạng nội dung (ví dụ: &lt;strong&gt;, &lt;em&gt;, &lt;ul&gt;, etc.)
                        </p>
                        @error('description')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Due Date Field -->
                    <div>
                        <label for="due_date" class="block text-sm font-semibold text-gray-900 mb-2">
                            Hạn nộp
                        </label>
                        <input
                            type="datetime-local"
                            id="due_date"
                            name="due_date"
                            class="block w-full rounded-lg border-gray-300 border shadow-sm px-4 py-2 text-gray-900 focus:border-blue-500 focus:ring-blue-500 focus:outline-none"
                            value="{{ old('due_date', $assignment->due_date ? $assignment->due_date->format('Y-m-d\TH:i') : '') }}"
                        >
                        <p class="text-xs text-gray-500 mt-2">
                            ⏰ Để trống nếu không có hạn nộp cụ thể
                        </p>
                        @error('due_date')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="pt-4 flex gap-3 border-t border-gray-200">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            Cập Nhật
                        </button>
                        <a
                            href="{{ route('lessons.show', $lesson->id) }}"
                            class="inline-flex items-center justify-center px-6 py-3 rounded-lg border border-gray-300 text-gray-700 font-semibold hover:bg-gray-50 transition"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                            Hủy
                        </a>
                        <button
                            type="button"
                            onclick="if(confirm('Bạn có chắc chắn muốn xóa bài tập này?')) { document.getElementById('deleteForm').submit(); }"
                            class="inline-flex items-center justify-center px-6 py-3 rounded-lg border border-red-300 text-red-700 font-semibold hover:bg-red-50 transition ml-auto"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            Xóa
                        </button>
                    </div>

                    <!-- Validation Messages -->
                    @if ($errors->any())
                        <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-red-800 font-semibold mb-2">Có lỗi xảy ra:</p>
                            <ul class="list-disc list-inside text-red-700 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </form>

                <!-- Delete Form (hidden) -->
                <form id="deleteForm" action="{{ route('admin.assignments.destroy', [$lesson->id, $assignment->id]) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
