<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin Hùng',
            'email' => 'admin@gmail.com',
            'email_verified_at' => now(),
            'password' => bcrypt('123456'),
            'role' => 'admin',
            'avatar' => '/images/avatar/avatar.jpg'
        ]);
        // Create 5 instructors
        User::factory(5)->instructor()->create();

        // Create 20 students
        User::factory(20)->create();

        // Create 10 courses with unique titles, proper image assignment and descriptions
        $courseTitles = [
            'Nhập môn Lập trình với C/C++',
            'Cấu trúc dữ liệu và Giải thuật',
            'Kỹ thuật lập trình nâng cao',
            'Lập trình hướng đối tượng (OOP)',
            'Cơ sở dữ liệu và Hệ quản trị CSDL',
            'Hệ điều hành',
            'Mạng máy tính',
            'Phân tích và Thiết kế hệ thống thông tin',
            'Lập trình Web Fullstack',
            'Phát triển ứng dụng di động',
        ];

        $courseDescriptions = [
            'Khóa học cơ bản về lập trình C/C++, bao gồm các khái niệm nền tảng và kỹ thuật lập trình cơ bản.',
            'Tìm hiểu về cấu trúc dữ liệu phổ biến và các thuật toán tối ưu hóa hiệu năng.',
            'Nâng cao kỹ năng lập trình với các mẫu thiết kế và best practices trong phát triển phần mềm.',
            'Học lập trình hướng đối tượng (OOP) với các nguyên tắc S.O.L.I.D và design patterns.',
            'Thiết kế, quản lý và tối ưu hóa cơ sở dữ liệu với các hệ quản trị CSDL hiện đại.',
            'Tìm hiểu cấu trúc, quản lý tài nguyên và lập trình hệ điều hành.',
            'Khám phá kiến trúc, giao thức mạng và lập trình ứng dụng mạng.',
            'Phân tích yêu cầu, thiết kế kiến trúc hệ thống thông tin cho doanh nghiệp.',
            'Trở thành Full Stack Developer với HTML, CSS, JavaScript, Node.js và cơ sở dữ liệu.',
            'Phát triển ứng dụng mobile cho iOS và Android với các công nghệ tân tiến.',
        ];

        $courseImages = [
            '/images/courses/nhapmonC.jpg',
            '/images/courses/cautrucdulieu.jpg',
            '/images/courses/laptrinhnangcao.jpg',
            '/images/courses/oop.jpg',
            '/images/courses/csdl.jpg',
            '/images/courses/hedieuhanh.jpg',
            '/images/courses/mangmaytinh.jpg',
            '/images/courses/phantichvathietke.jpg',
            '/images/courses/fullstack.jpg',
            '/images/courses/didong.jpg',
        ];

        // Create 10 courses with sequential assignment (no duplicates) - ALL PUBLISHED
        for ($i = 0; $i < 10; $i++) {
            Course::create([
                'instructor_id' => User::where('role', 'instructor')->inRandomOrder()->first()->id,
                'title' => $courseTitles[$i],
                'description' => $courseDescriptions[$i],
                'price' => fake()->randomElement([199000, 249000, 299000, 349000, 399000, 499000, 599000, 699000, 799000, 899000, 999000, 1099000, 1199000, 1299000, 1399000, 1499000, 1599000, 1699000, 1799000, 1899000, 1999000]),
                'image_url' => $courseImages[$i],
                'status' => 'published', // ENSURE ALL ARE PUBLISHED
            ]);
        }

        // Create 30 orders
        Order::factory(30)->create();

        // Create lessons for all courses
        $this->call(LessonSeeder::class);
