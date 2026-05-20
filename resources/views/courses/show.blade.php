@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-4">
                <li>
                    <a href="{{ route('courses.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">Khóa học</a>
                </li>
                <li class="text-gray-400">/</li>
                <li class="text-gray-900 font-medium">{{ $course->title }}</li>
            </ol>
        </nav>

        <!-- Course Header -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Course Image -->
                <div class="mb-8">
                    <div class="relative h-96 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg overflow-hidden">
                        <img src="{{ $course->image_url }}" alt="{{ $course->title }}" 
                            class="w-full h-full object-cover">
                    </div>
                </div>

                <!-- Course Title and Description -->
                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $course->title }}</h1>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        {{ $course->description }}
                    </p>
                </div>

                <!-- Instructor Card -->
                <div class="bg-white rounded-lg p-6 mb-8 border border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Giảng viên</h2>
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white text-2xl font-bold mr-4">
                            {{ substr($course->instructor->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">{{ $course->instructor->name }}</h3>
                            <p class="text-sm text-gray-600">Email: {{ $course->instructor->email }}</p>
                            <p class="text-sm text-gray-600">Vai trò: 
                                <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                    {{ ucfirst($course->instructor->role) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Course Details -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white rounded-lg p-4 border border-gray-200">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 mb-2">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <p class="text-xs text-gray-600">Mức độ khó</p>
                        <p class="text-lg font-bold text-gray-900">Trung bình</p>
                    </div>

                    <div class="bg-white rounded-lg p-4 border border-gray-200">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 mb-2">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-xs text-gray-600">Thời lượng</p>
                        <p class="text-lg font-bold text-gray-900">30 giờ</p>
                    </div>

                    <div class="bg-white rounded-lg p-4 border border-gray-200">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 mb-2">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-xs text-gray-600">Bài giảng</p>
                        <p class="text-lg font-bold text-gray-900">{{ $course->lessons()->count() }}</p>
                    </div>

                    <div class="bg-white rounded-lg p-4 border border-gray-200">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 mb-2">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <p class="text-xs text-gray-600">Học viên</p>
                        <p class="text-lg font-bold text-gray-900">{{ $course->orders()->where('status', 'completed')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                @if($isPurchased)
                <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
                    <a href="{{ route('lessons.index', $course->id) }}" class="w-full bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 transition text-center block">
                        ✓ Vào học ngay
                    </a>
                </div>
                @endif

                <!-- Admin Tools (Hiển thị cho instructor/admin mọi lúc) -->
                @if(auth()->check() && (auth()->id() === $course->instructor_id || auth()->user()->role === 'admin'))
                <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200 mt-4">
                    <p class="text-xs text-gray-600 mb-3 font-semibold">⚙️ CÔNG CỤ QUẢN LÝ</p>
                    
                    <!-- Thêm bài học -->
                    <a href="{{ route('admin.lessons.create') }}?course_id={{ $course->id }}" 
                       class="w-full inline-block text-center bg-white text-gray-800 border border-gray-300 font-semibold py-2 rounded-lg hover:bg-gray-50 transition text-sm mb-2">
                        Thêm Bài Học
                    </a>
                    
                    <!-- Toggle Status Form (Chủ khóa học hoặc Admin) -->
                    @if(auth()->id() === $course->instructor_id || strtolower((string) auth()->user()->role) === 'admin')
                        <form action="{{ route('admin.courses.toggle-status', $course->id) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            
                            @if($course->status === 'draft')
                                <button type="submit" class="w-full bg-white text-gray-800 border border-gray-300 font-semibold py-2 rounded-lg hover:bg-gray-50 transition text-sm">
                                    Công Khai Khóa Học
                                </button>
                            @else
                                <button type="submit" class="w-full bg-white text-gray-800 border border-gray-300 font-semibold py-2 rounded-lg hover:bg-gray-50 transition text-sm">
                                    Chuyển Thành Nháp
                                </button>
                            @endif
                        </form>
                    @endif

                    <!-- Xóa khóa học -->
                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST"
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa khóa học này không? Mọi bài học bên trong cũng sẽ bị xóa!');
                          return false;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-white text-gray-800 border border-gray-300 font-semibold py-2 rounded-lg hover:bg-gray-50 transition text-sm">
                            Xóa Khóa Học
                        </button>
                    </form>
                </div>
                @endif

                <!-- Course Info -->
                <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200 mt-4">
                    <h3 class="text-sm font-bold text-gray-900 mb-4">ℹ️ THÔNG TIN</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ngôn ngữ:</span>
                            <span class="font-medium text-gray-900">Tiếng Việt</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Cập nhật:</span>
                            <span class="font-medium text-gray-900">{{ $course->updated_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Danh mục:</span>
                            <span class="font-medium text-gray-900">Công nghệ</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lessons Section -->
        <div id="lessons-section" class="mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Danh sách bài học</h2>
            
            @if($course->lessons->count() > 0)
                <div class="space-y-3">
                    @foreach($course->lessons as $lesson)
                        <div class="bg-white rounded-lg border border-gray-200 p-4 hover:shadow-md transition">
                            @if($isPurchased)
                                <a href="{{ route('lessons.show', $lesson->id) }}" class="flex items-center justify-between group cursor-pointer">
                                    <div class="flex items-center flex-1">
                                        <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-600 font-bold text-sm mr-4">
                                            {{ $loop->iteration }}
                                        </span>
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900 group-hover:text-blue-600 transition">
                                                {{ $lesson->title }}
                                            </h3>
                                            @if($lesson->video_url)
                                                <p class="text-sm text-gray-500">Có video bài học</p>
                                            @endif
                                        </div>
                                    </div>
                                    <svg class="w-5 h-5 text-blue-600 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </a>
                            @else
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center flex-1">
                                        <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-gray-100 text-gray-600 font-bold text-sm mr-4">
                                            {{ $loop->iteration }}
                                        </span>
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900">
                                                {{ $lesson->title }}
                                            </h3>
                                            @if($lesson->video_url)
                                                <p class="text-sm text-gray-500">Có video bài học</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3 4a2 2 0 012-2h6a2 2 0 012 2v2a1 1 0 100 2H3a1 1 0 100 2h10a1 1 0 100-2h2a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2V4zm4 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="text-sm text-gray-600 font-medium">Khóa</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if(!$isPurchased)
                    <div class="mt-8 p-6 bg-blue-50 rounded-lg border border-blue-200">
                        <p class="text-gray-700 mb-4">
                            <strong>Mua khóa học để xem các bài học chi tiết</strong>
                        </p>
                        <a href="{{ route('checkout', $course->id) }}" class="inline-block px-6 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition">
                            Mua khóa học ngay
                        </a>
                    </div>
                @endif
            @else
                <div class="bg-white rounded-lg border border-gray-200 p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.248 6.253 2 10.998 2 17s4.248 10.747 10 10.747c5.752 0 10-4.998 10-10.747 0-5.688-4.126-10.405-9.172-10.747"></path>
                    </svg>
                    <p class="text-gray-600 text-lg">Khóa học này chưa có bài học</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
