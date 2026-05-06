@extends('layouts.app')

@section('title', 'Tin Tức - E-Learning')

@section('content')
<div class="py-12 bg-gradient-to-r from-blue-50 to-indigo-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Tin Tức & Cập Nhật</h1>
            <p class="text-lg text-gray-600">Những tin tức mới nhất về giáo dục trực tuyến</p>
        </div>

        <!-- News Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- News 1 -->
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.3A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <p class="text-sm text-blue-600 font-semibold mb-2">Lợi ích và hạn chế</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Lợi Ích Và Hạn Chế Của Việc Học Online Trong Năm 2025</h3>
                    <p class="text-gray-600 text-sm mb-4">Khám phá những lợi ích và thách thức của học trực tuyến trong bối cảnh giáo dục hiện đại.</p>
                    <a href="https://blog.vnresource.vn/loi-ich-va-han-che-cua-viec-hoc-online-trong-nam-2025/" target="_blank" class="text-blue-600 hover:text-blue-700 font-semibold">Đọc thêm →</a>
                </div>
            </article>

            <!-- News 2 -->
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-br from-purple-500 to-purple-700 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.5 1.5H5.75A2.75 2.75 0 003 4.25v11.5A2.75 2.75 0 005.75 18.5h8.5a2.75 2.75 0 002.75-2.75V6.5m-12-3h10m-10 4h10m-10 4h10m-10 4h6"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <p class="text-sm text-purple-600 font-semibold mb-2">Xu hướng học tập</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Lợi Ích Của Việc Học Online</h3>
                    <p class="text-gray-600 text-sm mb-4">Tìm hiểu các lợi ích chính của học tập trực tuyến và tại sao ngày càng nhiều học viên lựa chọn phương thức này.</p>
                    <a href="https://mona.media/giao-duc/loi-ich-cua-viec-hoc-online/" target="_blank" class="text-blue-600 hover:text-blue-700 font-semibold">Đọc thêm →</a>
                </div>
            </article>

            <!-- News 3 -->
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-br from-green-500 to-green-700 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.5 1.5H5.75A2.75 2.75 0 003 4.25v11.5A2.75 2.75 0 005.75 18.5h8.5a2.75 2.75 0 002.75-2.75V6.5m-1-4v4m-8-4v4M3 9.5h14"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <p class="text-sm text-green-600 font-semibold mb-2">Xu hướng tương lai</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Học Trực Tuyến - Xu Hướng Học Tập Của Tương Lai</h3>
                    <p class="text-gray-600 text-sm mb-4">Phân tích xu hướng học trực tuyến và vai trò của nó trong hệ thống giáo dục tương lai.</p>
                    <a href="https://giaoduc.net.vn/hoc-truc-tuyen-xu-huong-hoc-tap-cua-tuong-lai-post192597.gd" target="_blank" class="text-blue-600 hover:text-blue-700 font-semibold">Đọc thêm →</a>
                </div>
            </article>

            <!-- News 4 -->
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <p class="text-sm text-red-600 font-semibold mb-2">Công nghệ số</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Dạy Và Học Online - Xu Hướng Giáo Dục Tất Yếu</h3>
                    <p class="text-gray-600 text-sm mb-4">Khám phá cách giáo dục trực tuyến đang trở thành xu hướng bắt buộc trong thời đại công nghệ số.</p>
                    <a href="https://iigvietnam.com/day-va-hoc-online-xu-huong-giao-duc-tat-yeu-cua-ky-nguyen-cong-nghe-so/" target="_blank" class="text-blue-600 hover:text-blue-700 font-semibold">Đọc thêm →</a>
                </div>
            </article>

            <!-- News 5 -->
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-br from-yellow-500 to-yellow-700 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 7H7v6h6V7z"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <p class="text-sm text-yellow-600 font-semibold mb-2">Thị trường</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Thị Trường E-Learning Việt Nam</h3>
                    <p class="text-gray-600 text-sm mb-4">Cái nhìn sâu sắc về thị trường e-learning tại Việt Nam: quy mô, tốc độ phát triển và tiềm năng.</p>
                    <a href="https://khanhhung.academy/thi-truong-elearning-viet-nam/" target="_blank" class="text-blue-600 hover:text-blue-700 font-semibold">Đọc thêm →</a>
                </div>
            </article>

            <!-- News 6 -->
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <p class="text-sm text-indigo-600 font-semibold mb-2">Chuyển đổi số</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Giáo Dục Việt Nam Thời Kỳ Chuyển Đổi Số</h3>
                    <p class="text-gray-600 text-sm mb-4">Phân tích thực trạng, thách thức và các giải pháp đột phá cho giáo dục thời kỳ chuyển đổi số.</p>
                    <a href="https://vjst.vn/giao-duc-viet-nam-thoi-ky-chuyen-doi-so-thuc-trang-thach-thuc-va-giai-phap-dot-pha-68618.html" target="_blank" class="text-blue-600 hover:text-blue-700 font-semibold">Đọc thêm →</a>
                </div>
            </article>

            <!-- News 7 -->
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-br from-pink-500 to-pink-700 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.3A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <p class="text-sm text-pink-600 font-semibold mb-2">Nền tảng học</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">E-Learning Là Gì Và Những Ưu Điểm</h3>
                    <p class="text-gray-600 text-sm mb-4">Giới thiệu khái niệm e-learning, các đặc điểm và ưu điểm của phương pháp học tập hiện đại này.</p>
                    <a href="https://phx-smartschool.com/e-learning" target="_blank" class="text-blue-600 hover:text-blue-700 font-semibold">Đọc thêm →</a>
                </div>
            </article>

            <!-- News 8 -->
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-br from-cyan-500 to-cyan-700 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.5 1.5H5.75A2.75 2.75 0 003 4.25v11.5A2.75 2.75 0 005.75 18.5h8.5a2.75 2.75 0 002.75-2.75V6.5m-12-3h10m-10 4h10m-10 4h10m-10 4h6"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <p class="text-sm text-cyan-600 font-semibold mb-2">Ứng dụng thực tế</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Ứng Dụng E-Learning Trong Dạy Học</h3>
                    <p class="text-gray-600 text-sm mb-4">Khám phá những ứng dụng thực tế của e-learning trong các nhà trường và cơ sở giáo dục.</p>
                    <a href="https://quangtri.edu.vn/tin-tuc-su-kien/nghien-cuu-khoa-hoc/ung-dung-e-learning-trong-day-hoc-.html" target="_blank" class="text-blue-600 hover:text-blue-700 font-semibold">Đọc thêm →</a>
                </div>
            </article>

            <!-- News 9 -->
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.5 1.5H5.75A2.75 2.75 0 003 4.25v11.5A2.75 2.75 0 005.75 18.5h8.5a2.75 2.75 0 002.75-2.75V6.5"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <p class="text-sm text-teal-600 font-semibold mb-2">Xu hướng 2026</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Xu Hướng Học Trực Tuyến Năm 2026</h3>
                    <p class="text-gray-600 text-sm mb-4">Dự báo xu hướng học trực tuyến của các trường đại học trong năm 2026 với toàn cảnh và dự báo chính xác.</p>
                    <a href="https://dec.neu.edu.vn/xu-huong-hoc-truc-tuyen-nam-2026-cua-cac-truong-dai-hoc-toan-canh-va-du-bao" target="_blank" class="text-blue-600 hover:text-blue-700 font-semibold">Đọc thêm →</a>
                </div>
            </article>

            <!-- News 10 -->
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="h-48 bg-gradient-to-br from-orange-500 to-orange-700 flex items-center justify-center">
                    <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <p class="text-sm text-orange-600 font-semibold mb-2">Chuyển đổi số</p>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Chuyển Đổi Số Ngành Giáo Dục</h3>
                    <p class="text-gray-600 text-sm mb-4">Khám phá cách chuyển đổi số đang ảnh hưởng và cải thiện ngành giáo dục Việt Nam.</p>
                    <a href="https://baomoi.com/chuyen-doi-so-nganh-giao-duc-ca-ve-quy-mo-toc-do-chieu-sau-c51448938.epi" target="_blank" class="text-blue-600 hover:text-blue-700 font-semibold">Đọc thêm →</a>
                </div>
            </article>
        </div>
    </div>
</div>
@endsection
