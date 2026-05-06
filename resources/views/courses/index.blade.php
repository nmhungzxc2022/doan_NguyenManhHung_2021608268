@extends('layouts.app')

@section('title', 'Danh Sách Khóa Học')

@section('content')
<!-- Hero Banner Component -->
@include('components.hero-banner')

<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-12 flex flex-col gap-5 md:flex-row md:items-start md:justify-between">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-4">Khám Phá Khóa Học</h1>
                <p class="text-lg text-gray-600">Hơn 100+ khóa học được thiết kế bởi các chuyên gia hàng đầu</p>
            </div>

            @if(auth()->check() && in_array(strtolower((string) auth()->user()->role), ['admin', 'instructor']))
                <a
                    href="{{ route('admin.courses.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:from-blue-700 hover:to-indigo-700 hover:shadow-xl"
                >
                    <span class="text-base leading-none">+</span>
                    <span>Tạo khóa học mới</span>
                </a>
            @endif
        </div>

        <!-- Filter Section - Visible only when authenticated -->
        @auth
        <form method="GET" action="{{ route('courses.index') }}" class="mb-8">
            <div class="flex flex-col sm:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <input type="text" name="search" placeholder="Tìm kiếm khóa học..." 
                        value="{{ request('search') }}"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <!-- Status Filter -->
                <select name="status" class="min-w-[180px] px-4 py-3 rounded-lg border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Tất cả khóa học</option>
                    <option value="published" {{ request('status') === 'published' || !request('status') ? 'selected' : '' }}>Đang học</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Sắp ra mắt</option>
                </select>

                <!-- Sort -->
                <select name="sort" class="min-w-[180px] px-4 py-3 rounded-lg border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="newest" {{ request('sort') === 'newest' || !request('sort') ? 'selected' : '' }}>Mới nhất</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Giá: Thấp tới Cao</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Giá: Cao tới Thấp</option>
                </select>

                <!-- Submit Button -->
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition whitespace-nowrap">
                    Lọc
                </button>
            </div>
        </form>
        @endauth

        <!-- Courses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @forelse($courses as $course)
                <!-- Course Card - Fully Clickable -->
                <a href="{{ route('courses.show', $course->id) }}" class="group bg-white rounded-lg shadow-md hover:shadow-2xl transition-shadow duration-300 overflow-hidden h-full flex flex-col">
                    <!-- Course Image -->
                    <div class="relative h-48 bg-gradient-to-br from-blue-400 to-blue-600 overflow-hidden">
                        <img src="{{ $course->image_url }}" alt="{{ $course->title }}" 
                            class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                        
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                        
                        <!-- Đang học Tag -->
                        @if(in_array($course->id, $purchasedCourseIds))
                            <div class="absolute top-3 right-3 bg-green-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                Đang học
                            </div>
                        @endif
                    </div>

                    <!-- Course Content -->
                    <div class="p-6 flex flex-col flex-1">
                        <!-- Title -->
                        <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition">
                            {{ $course->title }}
                        </h3>

                        <!-- Description -->
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2 flex-1">
                            {{ $course->description }}
                        </p>

                        <!-- Instructor Info -->
                        <div class="flex items-center mb-4 pb-4 border-b border-gray-200">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold mr-3">
                                {{ substr($course->instructor->name, 0, 1) }}
                            </div>
                            <div class="flex-1">
                                <p class="text-xs font-semibold text-gray-600">Giảng viên</p>
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $course->instructor->name }}</p>
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="flex items-center justify-between">
                            <p class="text-2xl font-bold text-blue-600">
                                {{ number_format($course->price, 0, ',', '.') }} ₫
                            </p>
                            <svg class="w-5 h-5 text-blue-600 group-hover:translate-x-1 transition-transform">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </a>
            @empty
                <!-- Empty State -->
                <div class="col-span-full">
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                        </svg>
                        <p class="mt-4 text-lg font-medium text-gray-900">Không tìm thấy khóa học</p>
                        <p class="mt-2 text-gray-600">Vui lòng thử tìm kiếm hoặc lọc khác</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- View More Button or Pagination -->
        @if($isHome)
            <!-- Featured View More Button -->
            <div class="flex justify-center mt-12">
                <a href="{{ route('courses.index', ['all' => 'true']) }}" class="inline-flex items-center px-8 py-4 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors duration-300 shadow-lg hover:shadow-xl">
                    <span>Xem Thêm Khóa Học</span>
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        @else
            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

