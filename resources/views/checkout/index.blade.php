@extends('layouts.app')

@section('title', 'Thanh toán - E-Learning')

@section('content')
<div class="py-12 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Thanh toán khóa học</h1>
            <p class="text-gray-600">Hoàn tất đơn hàng của bạn</p>
        </div>

        <!-- Checkout Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Payment Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Thông tin thanh toán</h2>
                    
                    <form action="{{ route('payment.create', $course->id) }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- Personal Info -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Họ và tên</label>
                            <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" readonly>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" readonly>
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-4">Phương thức thanh toán</label>
                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <input type="radio" id="method_vnpay" name="payment_method" value="vnpay" checked class="w-4 h-4 text-blue-600">
                                    <label for="method_vnpay" class="ml-3 block text-sm text-gray-700">
                                        VNPay (Thẻ ngân hàng, Ví điện tử)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Terms -->
                        <div class="flex items-start">
                            <input type="checkbox" id="terms" name="terms" class="w-4 h-4 text-blue-600 mt-1" required>
                            <label for="terms" class="ml-3 block text-sm text-gray-700">
                                Tôi đồng ý với <a href="#" class="text-blue-600 hover:underline">Điều khoản dịch vụ</a> và <a href="#" class="text-blue-600 hover:underline">Chính sách bảo mật</a>
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition">
                            Thanh toán qua VNPay
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-8 sticky top-20">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Tóm tắt đơn hàng</h3>
                    
                    <div class="space-y-4 pb-4 border-b border-gray-200">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Khóa học</p>
                            <p class="font-medium text-gray-900">{{ $course->title }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Giảng viên</p>
                            <p class="font-medium text-gray-900">{{ $course->instructor->name }}</p>
                        </div>
                    </div>

                    <div class="space-y-3 my-6 py-6 border-b border-gray-200">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Giá khóa học</span>
                            <span class="font-medium text-gray-900">{{ number_format($course->price, 0, ',', '.') }}₫</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Giảm giá</span>
                            <span class="font-medium text-gray-900">0₫</span>
                        </div>
                    </div>

                    <div class="flex justify-between mb-6">
                        <span class="text-lg font-bold text-gray-900">Tổng cộng</span>
                        <span class="text-2xl font-bold text-blue-600">{{ number_format($course->price, 0, ',', '.') }}₫</span>
                    </div>

                    <a href="{{ route('courses.show', $course->id) }}" class="block text-center py-2 px-4 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                        ← Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
