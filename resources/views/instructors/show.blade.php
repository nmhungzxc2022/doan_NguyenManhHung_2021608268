@extends('layouts.app')

@section('title', 'Khóa học của ' . $instructor->name)

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-4">
                <li>
                    <a href="{{ route('instructors.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">Giảng viên</a>
                </li>
                <li class="text-gray-400">/</li>
                <li class="text-gray-900 font-medium">{{ $instructor->name }}</li>
            </ol>
        </nav>

        <!-- Instructor Header -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-12">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-8">
                <!-- Avatar -->
                <img src="{{ $instructor->avatar }}" alt="{{ $instructor->name }}" 
                    class="w-40 h-40 rounded-full shadow-lg flex-shrink-0 object-cover border-2 border-blue-100">

                <!-- Info -->
                <div class="flex-1 text-center sm:text-left">
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $instructor->name }}</h1>
                    <p class="text-lg text-gray-600 mb-4">{{ $instructor->email }}</p>
                    
                    <!-- Courses Count -->
                    <div class="bg-blue-50 rounded-lg p-4 inline-block">
                        <p class="text-sm text-gray-600">Số khóa học</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $courses->total() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses Section -->
        <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Khóa Học của {{ $instructor->name }}</h2>

            <!-- Courses Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @forelse($courses as $course)
                    <!-- Course Card - Fully Clickable -->
                    <a href="{{ route('courses.show', $course->id) }}" class="group bg-white rounded-lg shadow-md hover:shadow-2xl transition-shadow duration-300 overflow-hidden h-full flex flex-col">
                        <!-- Course Image -->
                        <div class="relative h-48 bg-gradient-to-br from-blue-400 to-blue-600 overflow-hidden">
                            <img src="{{ $course->image_url }}" alt="{{ $course->title }}" 
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            
                            <!-- Overlay -->
                            <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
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

                            <!-- Price and Button -->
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
                            <p class="mt-4 text-lg font-medium text-gray-900">Giảng viên chưa có khóa học nào</p>
                            <p class="mt-2 text-gray-600">Vui lòng quay lại sau</p>
                        </div>
                    </div>
                @endforelse
            </div>
 
            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $courses->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
