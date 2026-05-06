@extends('layouts.app')

@section('title', 'Liên Hệ - E-Learning')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Liên Hệ Với Chúng Tôi</h1>
            <p class="text-lg text-gray-600">Chúng tôi ở đây để giúp bạn. Hãy liên hệ với chúng tôi bất cứ lúc nào.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Gửi Tin Nhắn</h2>
                <form action="#" method="POST" class="space-y-4">
                    @csrf
                    
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tên của bạn</label>
                        <input type="text" id="name" name="name" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Subject -->
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Chủ đề</label>
                        <input type="text" id="subject" name="subject" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Tin nhắn</label>
                        <textarea id="message" name="message" rows="5" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                        Gửi Tin Nhắn
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="space-y-8">
                <!-- Email -->
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Email</h3>
                    <p class="text-gray-600 mb-2">Gửi email cho chúng tôi bất cứ lúc nào để được hỗ trợ.</p>
                    <a href="mailto:info@elearning.com" class="text-blue-600 hover:text-blue-700 font-semibold">info@elearning.com</a>
                </div>

                <!-- Phone -->
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Điện Thoại</h3>
                    <p class="text-gray-600 mb-2">Gọi cho chúng tôi trong giờ làm việc.</p>
                    <a href="tel:+84123456789" class="text-blue-600 hover:text-blue-700 font-semibold">+84 (123) 456 789</a>
                </div>

                <!-- Address -->
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Địa Chỉ</h3>
                    <p class="text-gray-600">
                        123 Đường Nguyễn Huệ<br>
                        Quận 1, TP Hồ Chí Minh<br>
                        Việt Nam
                    </p>
                </div>

                <!-- Hours -->
                <div class="bg-white rounded-lg shadow-md p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Giờ Làm Việc</h3>
                    <p class="text-gray-600">
                        Thứ Hai - Thứ Sáu: 9:00 AM - 6:00 PM<br>
                        Thứ Bảy: 10:00 AM - 4:00 PM<br>
                        Chủ Nhật: Đóng cửa
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
