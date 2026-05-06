@extends('layouts.app')

@section('title', 'Trợ giúp - E-Learning')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Trợ Giúp</h1>
            <p class="text-lg text-gray-600">Tìm câu trả lời cho các câu hỏi thường gặp</p>
        </div>

        <!-- Help Sections -->
        <div class="space-y-8">
            <!-- Getting Started -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Bắt Đầu</h2>
                <div class="space-y-4 text-gray-600">
                    <p><strong>Làm cách nào để tạo tài khoản?</strong></p>
                    <p>Nhấp vào nút "Đăng ký" ở trên cùng bên phải, điền thông tin cá nhân của bạn và làm theo hướng dẫn.</p>
                    
                    <hr class="my-6">
                    
                    <p><strong>Làm cách nào để tìm khóa học phù hợp?</strong></p>
                    <p>Sử dụng thanh tìm kiếm trên trang chủ để tìm khóa học theo tên hoặc chủ đề. Bạn cũng có thể lọc theo trạng thái khóa học.</p>
                </div>
            </div>

            <!-- Account Management -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Quản Lý Tài Khoản</h2>
                <div class="space-y-4 text-gray-600">
                    <p><strong>Làm cách nào để cập nhật hồ sơ?</strong></p>
                    <p>Đăng nhập vào tài khoản của bạn, nhấp vào tên người dùng ở góc trên cùng bên phải và chọn "Hồ sơ cá nhân".</p>
                    
                    <hr class="my-6">
                    
                    <p><strong>Làm cách nào nếu quên mật khẩu?</strong></p>
                    <p>Nhấp vào liên kết "Quên mật khẩu?" trên trang đăng nhập, nhập email của bạn, và làm theo hướng dẫn được gửi đến email.</p>
                </div>
            </div>

            <!-- Learning -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Học Tập</h2>
                <div class="space-y-4 text-gray-600">
                    <p><strong>Làm cách nào để bắt đầu một khóa học?</strong></p>
                    <p>Truy cập trang chi tiết khóa học và nhấp vào nút "Mua khóa học" để hoàn tất thanh toán.</p>
                    
                    <hr class="my-6">
                    
                    <p><strong>Khi nào tôi có thể truy cập nội dung khóa học?</strong></p>
                    <p>Sau khi hoàn tất thanh toán, bạn sẽ có quyền truy cập ngay lập tức vào tất cả nội dung khóa học.</p>
                </div>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="bg-blue-50 rounded-lg shadow-md p-8 mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Không Tìm Thấy Câu Trả Lời?</h2>
            <p class="text-gray-600 mb-6">Nếu bạn không tìm thấy câu trả lời cho câu hỏi của mình, vui lòng liên hệ với chúng tôi.</p>
            <a href="{{ route('contact') }}" class="inline-block px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                Liên Hệ Với Chúng Tôi
            </a>
        </div>
    </div>
</div>
@endsection
