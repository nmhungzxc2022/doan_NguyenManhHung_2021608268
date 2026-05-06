@extends('layouts.app')

@section('title', 'Thanh toán thành công')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <!-- Success Icon -->
            <div class="mb-6">
                <div class="inline-flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>

            <!-- Message -->
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Thanh toán thành công!</h1>
            <p class="text-lg text-gray-600 mb-8">
                Bạn đã mua khóa học {{ $order->course->title }} thành công.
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
                        <span class="text-gray-600">Giáo viên:</span>
                        <span class="font-medium text-gray-900">{{ $order->course->instructor->name }}</span>
                    </div>
                    <div class="flex justify-between border-t pt-3">
                        <span class="text-gray-600">Tổng tiền:</span>
                        <span class="text-lg font-bold text-blue-600">{{ number_format($order->total_price, 0, ',', '.') }}₫</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Ngày thanh toán:</span>
                        <span class="font-medium text-gray-900">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <a href="{{ route('lessons.index', $order->course_id) }}" class="block w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition">
                    Vào học ngay
                </a>
                <a href="{{ route('courses.index') }}" class="block w-full border border-blue-600 text-blue-600 font-bold py-3 rounded-lg hover:bg-blue-50 transition">
                    Quay lại danh sách khóa học
                </a>
            </div>

            <!-- Note -->
            <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-sm text-gray-700">
                    <strong>✓ Lưu ý:</strong> Bạn có thể truy cập khóa học này mọi lúc từ dashboard của mình.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
