<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Khóa Học Trực Tuyến') - E-Learning</title>

        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Vite for additional assets if needed -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
        </style>
    </head>
    <body class="bg-white text-gray-900">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo + Navigation -->
                    <div class="flex items-center space-x-8">
                        <!-- Logo -->
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-lg">E</span>
                            </div>
                            <a href="/" class="text-xl font-bold text-gray-900">E-Learning</a>
                        </div>

                        <!-- Navigation Links -->
                        <div class="flex items-center space-x-6">
                            <!-- Courses Link -->
                            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition">
                                Khóa học
                            </a>

                            <!-- Instructors Link -->
                            <a href="{{ route('instructors.index') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition">
                                Giảng viên
                            </a>

                            <!-- News Link -->
                            <a href="{{ route('news') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition">
                                Tin tức
                            </a>
                        </div>
                    </div>

                    <!-- Auth Links -->
                    <div class="flex items-center space-x-6">
                        @auth
                            <!-- Authenticated User Menu -->
                            <div class="relative group">
                                <button class="flex items-center space-x-2 text-sm font-medium text-gray-700 hover:text-blue-600">
                                    <span>{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" fill-rule="evenodd"></path>
                                    </svg>
                                </button>

                                <!-- Dropdown Menu -->
                                <div class="absolute right-0 w-48 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 py-2 border border-gray-200">
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Hồ sơ cá nhân
                                    </a>
                                    @if(Auth::user()->role === 'admin' || Auth::user()->role === 'instructor')
                                        <a href="{{ route('admin.revenue.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Thống kê doanh thu
                                        </a>
                                    @else
                                        <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Dashboard
                                        </a>
                                    @endif
                                    <a href="{{ route('invoices.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Hóa đơn của tôi
                                    </a>
                                    <hr class="my-2 border-gray-200">
                                    <form method="POST" action="{{ route('logout') }}" class="block">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                            Đăng xuất
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <!-- Guest User Links -->
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition">
                                Đăng nhập
                            </a>
                            <a href="{{ route('register') }}" class="text-sm font-medium bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                Đăng ký
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-1 bg-gray-50">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- About -->
                    <div>
                        <h3 class="text-lg font-bold mb-4">Về E-Learning</h3>
                        <p class="text-gray-600 text-sm">Nền tảng học tập trực tuyến hàng đầu với các khóa học chất lượng cao.</p>
                    </div>

                    <!-- Support -->
                    <div>
                        <h3 class="text-lg font-bold mb-4">Hỗ trợ</h3>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('help') }}" class="text-gray-600 hover:text-blue-600">Trợ giúp</a></li>
                            <li><a href="{{ route('faq') }}" class="text-gray-600 hover:text-blue-600">FAQ</a></li>
                            <li><a href="{{ route('contact') }}" class="text-gray-600 hover:text-blue-600">Liên hệ</a></li>
                        </ul>
                    </div>

                    <!-- Company -->
                    <div>
                        <h3 class="text-lg font-bold mb-4">Công ty</h3>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="text-gray-600 hover:text-blue-600">Chính sách</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-blue-600">Điều khoản</a></li>
                        </ul>
                    </div>

                    <!-- Contact -->
                    <div>
                        <h3 class="text-lg font-bold mb-4">Liên hệ</h3>
                        <p class="text-gray-600 text-sm mb-2">Email: info@elearning.com</p>
                        <p class="text-gray-600 text-sm">Phone: +84 123 456 789</p>
                    </div>
                </div>

                <!-- Copyright -->
                <div class="border-t border-gray-200 mt-8 pt-8 text-center">
                    <p class="text-gray-600 text-sm">&copy; 2024 E-Learning. Tất cả quyền được bảo lưu.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
