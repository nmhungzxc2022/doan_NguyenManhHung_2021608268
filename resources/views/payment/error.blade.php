@extends('layouts.app')

@section('title', 'Thanh toán thất bại')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <!-- Error Icon -->
            <div class="mb-6">
                <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                    <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
            </div>

            <!-- Message -->
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Thanh toán thất bại!</h1>
            <p class="text-lg text-gray-600 mb-8">
                Đã xảy ra lỗi trong quá trình xử lý thanh toán. Vui lòng thử lại.
            </p>

            <!-- Order Details -->
            <div class="bg-gray-50 rounded-lg p-6 mb-8 text-left">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Thông tin đơn hàng</h2>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Mã đơn hàng:</span>
                        <span class="font-medium text-gray-900">{{ $order->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Khóa học:</span>
                        <span class="font-medium text-gray-900">{{ $order->course->title }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Số tiền:</span>
                        <span class="font-medium text-gray-900">{{ number_format($order->total_price, 0, ',', '.') }}₫</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Trạng thái:</span>
                        <span class="inline-block px-3 py-1 bg-red-100 text-red-800 rounded font-medium text-sm">Thất bại</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <a href="{{ route('checkout', $order->course_id) }}" class="block w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition">
                    Thử thanh toán lại
                </a>
                <a href="{{ route('courses.show', $order->course_id) }}" class="block w-full border border-blue-600 text-blue-600 font-bold py-3 rounded-lg hover:bg-blue-50 transition">
                    Quay lại chi tiết khóa học
                </a>
            </div>

            <!-- Help -->
            <div class="mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-sm text-gray-700">
                    <strong>⚠️ Gặp vấn đề?</strong> Nếu bạn vẫn gặp sự cố, vui lòng <a href="{{ route('contact') }}" class="text-blue-600 hover:underline">liên hệ hỗ trợ</a>.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
