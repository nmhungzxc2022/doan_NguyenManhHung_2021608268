@extends('layouts.app')

@section('title', 'Trang Chủ - E-Learning')

@section('content')
<!-- Hero Banner Component -->
@include('components.hero-banner')

<!-- Introduction Section -->
<div class="py-16 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left: Content -->
            <div class="flex flex-col space-y-6">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">
                    Học Tập Online - Xu Hướng Giáo Dục Tương Lai
                </h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    E-Learning là một hình thức giáo dục đang phát triển mạnh mẽ, cho phép bạn học tập mọi lúc, 
                    mọi nơi với linh hoạn tối đa. Không còn giới hạn về không gian, bạn chỉ cần một chiếc máy tính 
                    hoặc điện thoại thông minh để tiếp cận kiến thức từ các chuyên gia hàng đầu.
                </p>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Hệ thống E-Learning của chúng tôi được thiết kế để giúp bạn:
                </p>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-500 mr-4 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        <span class="text-gray-700"><strong>Học Linh Hoạt:</strong> Học theo tốc độ của bạn, không bị áp lực thời gian</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-500 mr-4 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        <span class="text-gray-700"><strong>Tiết Kiệm Chi Phí:</strong> Giá cả hợp lý, tiết kiệm lên đến 70% so với học trực tiếp</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-500 mr-4 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        <span class="text-gray-700"><strong>Giảng Viên Hàng Đầu:</strong> Học từ những chuyên gia có kinh nghiệm trong ngành</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-500 mr-4 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        <span class="text-gray-700"><strong>Truy Cập Trọn Đời:</strong> Liên tục cập nhật nội dung và tài liệu học tập</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-500 mr-4 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        <span class="text-gray-700"><strong>Chứng Chỉ Kỹ Thuật Số:</strong> Nhận chứng chỉ có giá trị sau khi hoàn thành khóa học</span>
                    </li>
                </ul>
            </div>

            <!-- Right: Image -->
            <div class="flex justify-center">
                <div class="relative w-full max-w-md h-[400px] rounded-2xl overflow-hidden shadow-xl">
                    <img src="/images/banner/elearning2.jpg" alt="Học Tập Online" class="w-full h-full object-cover">
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent flex items-end justify-center pb-8">
                        <div class="text-center text-white">
                            <p class="text-lg font-semibold">Học Tập Online</p>
                            <p class="text-sm text-gray-200">Linh hoạt - Hiệu quả - Chất lượng</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-16 sm:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                Tính Năng Của Hệ Thống E-Learning
            </h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Nền tảng học tập của chúng tôi được trang bị đầy đủ các công cụ và tính năng 
                giúp bạn đạt được mục tiêu học tập một cách hiệu quả nhất.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Giao Diện Thân Thiện</h3>
                <p class="text-gray-600">
                    Thiết kế đơn giản, dễ sử dụng giúp bạn nhanh chóng làm quen và bắt đầu học tập.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Nội Dung Chất Lượng</h3>
                <p class="text-gray-600">
                    Tất cả khóa học được biên soạn bởi các chuyên gia với kinh nghiệm thực tiễn.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11 9H9c0 .552-.448 1-1 1s-1-.448-1-1h-.5C6.9 9 6 9.9 6 11v10c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2v-10c0-1.1-.9-2-2-2H12c0-.552-.448-1-1-1s-1 .448-1 1zm6 12H8v-10h9v10z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Khóa Học Đa Dạng</h3>
                <p class="text-gray-600">
                    Hơn 50+ khóa học thuộc các lĩnh vực công nghệ khác nhau từ cơ bản đến nâng cao.
                </p>
            </div>

            <!-- Feature 4 -->
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Hỗ Trợ 24/7</h3>
                <p class="text-gray-600">
                    Đội ngũ hỗ trợ luôn sẵn sàng giúp đỡ bạn trong quá trình học tập.
                </p>
            </div>

            <!-- Feature 5 -->
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Chứng Chỉ Kỹ Thuật Số</h3>
                <p class="text-gray-600">
                    Nhận chứng chỉ sau khi hoàn thành khóa học để thêm kinh nghiệm cho CV.
                </p>
            </div>

            <!-- Feature 6 -->
            <div class="bg-white p-8 rounded-lg shadow-md hover:shadow-lg transition">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Cộng Đồng Học Tập</h3>
                <p class="text-gray-600">
                    Kết nối với hàng ngàn học viên khác, chia sẻ kiến thức và kinh nghiệm.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="py-16 sm:py-24 bg-blue-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold text-white mb-6">
            Sẵn Sàng Bắt Đầu Hành Trình Học Tập Của Bạn?
        </h2>
        <p class="text-lg text-blue-100 mb-10">
            Tham gia cùng 100,000+ học viên đã tin tưởng chúng tôi. Đừng bỏ lỡ cơ hội nâng cao kỹ năng của bạn.
        </p>
        <a href="{{ route('courses.index') }}" class="inline-flex items-center px-10 py-4 bg-white text-blue-600 font-bold rounded-lg hover:bg-blue-50 transition-colors duration-300 shadow-lg hover:shadow-xl">
            <span>Khám Phá Khóa Học</span>
            <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
            </svg>
        </a>
    </div>
</div>
@endsection
