@extends('layouts.app')

@section('title', 'Danh Sách Giảng Viên')

@section('content')
<div class="py-12 bg-gradient-to-r from-blue-50 to-indigo-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Các Giảng Viên Hàng Đầu</h1>
            <p class="text-lg text-gray-600">Tìm hiểu từ những chuyên gia tại lĩnh vực công nghệ thông tin</p>
        </div>

        <!-- Instructors Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @forelse($instructors as $instructor)
                <!-- Instructor Card -->
                <div class="group bg-white rounded-lg shadow-md hover:shadow-2xl transition-shadow duration-300 overflow-hidden">
                    <!-- Avatar Background -->
                    <div class="h-32 bg-gradient-to-r from-blue-400 to-blue-600"></div>

                    <!-- Card Content -->
                    <div class="px-6 pb-6">
                        <!-- Avatar -->
                        <div class="flex justify-center -mt-16 mb-4">
                            <img src="{{ $instructor->avatar }}" alt="{{ $instructor->name }}" 
                                class="w-32 h-32 rounded-full border-4 border-white shadow-lg object-cover">
                        </div>

                        <!-- Instructor Info -->
                        <div class="text-center mb-4">
                            <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $instructor->name }}</h3>
                            <p class="text-sm text-gray-600 mb-2">{{ $instructor->email }}</p>
                            <div class="flex justify-center">
                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                    Giảng viên
                                </span>
                            </div>
                        </div>

                        <!-- Courses Count -->
                        <div class="bg-gray-50 rounded-lg p-4 mb-4">
                            <p class="text-center text-sm text-gray-600 mb-1">Số khóa học</p>
                            <p class="text-center text-3xl font-bold text-blue-600">{{ $instructor->courses_count }}</p>
                        </div>

                        <!-- View Courses Button -->
                        <a href="{{ route('instructors.show', $instructor->id) }}" 
                            class="block w-full text-center px-4 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors duration-300 group-hover:shadow-md">
                            Xem Khóa Học
                        </a>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="col-span-full">
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <p class="mt-4 text-lg font-medium text-gray-900">Không tìm thấy giảng viên</p>
                        <p class="mt-2 text-gray-600">Vui lòng thử lại sau</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $instructors->links() }}
        </div>
    </div>
</div>
@endsection
