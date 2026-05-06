<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Faker\Factory as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear old lessons first
        Lesson::truncate();
        
        $faker = Faker::create('vi_VN');
        
        // List of sample YouTube video URLs
        $videoUrls = [
            'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'https://www.youtube.com/embed/9bZkp7q19f0',
            'https://www.youtube.com/embed/jNQXAC9IVRw',
            'https://www.youtube.com/embed/VOC3huqHrRQ',
            'https://www.youtube.com/embed/kJQP7kiw9Fk',
        ];

        // Lesson titles for different subjects (matching actual course titles)
        $lessonTitles = [
            'Nhập môn Lập trình với C/C++' => [
                'Bài 1: Giới thiệu C/C++ và cài đặt',
                'Bài 2: Biến, kiểu dữ liệu và toán tử',
                'Bài 3: Câu lệnh điều kiện và vòng lặp',
                'Bài 4: Hàm và modularization',
                'Bài 5: Mảng và chuỗi',
                'Bài 6: Con trỏ (Pointers)',
                'Bài 7: Định dạng file và IO',
                'Bài 8: Xử lý lỗi và debugging',
            ],
            'Cấu trúc dữ liệu và Giải thuật' => [
                'Bài 1: Mảng và danh sách liên kết',
                'Bài 2: Stack (Ngăn xếp)',
                'Bài 3: Queue (Hàng đợi)',
                'Bài 4: Cây nhị phân (Binary Tree)',
                'Bài 5: Đồ thị (Graph)',
                'Bài 6: Bảng băm (Hash Table)',
                'Bài 7: Sắp xếp - Sorting Algorithms',
            ],
            'Kỹ thuật lập trình nâng cao' => [
                'Bài 1: Design Patterns cơ bản',
                'Bài 2: Singleton Pattern',
                'Bài 3: Factory Pattern',
                'Bài 4: Observer Pattern',
                'Bài 5: Decorator Pattern',
                'Bài 6: MVC Architecture',
                'Bài 7: Clean Code và Best Practices',
            ],
            'Lập trình hướng đối tượng (OOP)' => [
                'Bài 1: Khái niệm Class và Object',
                'Bài 2: Encapsulation (Đóng gói)',
                'Bài 3: Inheritance (Kế thừa)',
                'Bài 4: Polymorphism (Đa hình)',
                'Bài 5: Abstract Class và Interface',
                'Bài 6: Composition vs Inheritance',
            ],
            'Cơ sở dữ liệu và Hệ quản trị CSDL' => [
                'Bài 1: Khái niệm cơ bản về CSDL',
                'Bài 2: Mô hình Relational',
                'Bài 3: SQL - SELECT và WHERE',
                'Bài 4: JOIN - Kết hợp bảng',
                'Bài 5: Aggregate Functions',
                'Bài 6: Subqueries và CTE',
                'Bài 7: Transactions và ACID',
                'Bài 8: Optimization và Indexing',
            ],
            'Hệ điều hành' => [
                'Bài 1: Giới thiệu Hệ Điều Hành',
                'Bài 2: Process và Thread',
                'Bài 3: CPU Scheduling',
                'Bài 4: Memory Management',
                'Bài 5: Virtual Memory',
                'Bài 6: File System',
            ],
            'Mạng máy tính' => [
                'Bài 1: Mô hình OSI và TCP/IP',
                'Bài 2: IP Addressing và Subnetting',
                'Bài 3: Routing Protocols',
                'Bài 4: TCP/UDP Protocol',
                'Bài 5: DNS và DHCP',
                'Bài 6: Network Security',
            ],
            'Phân tích và Thiết kế hệ thống thông tin' => [
                'Bài 1: Vòng đời phát triển phần mềm',
                'Bài 2: Requirements Analysis',
                'Bài 3: Design Patterns',
                'Bài 4: UML Diagrams',
                'Bài 5: Database Design',
                'Bài 6: System Testing',
            ],
            'Lập trình Web Fullstack' => [
                'Bài 1: HTML5 cơ bản',
                'Bài 2: CSS3 và Flexbox',
                'Bài 3: JavaScript cơ bản',
                'Bài 4: DOM Manipulation',
                'Bài 5: Backend với Node.js/Express',
                'Bài 6: RESTful API',
                'Bài 7: Database integration',
                'Bài 8: Deployment và DevOps',
            ],
            'Phát triển ứng dụng di động' => [
                'Bài 1: Giới thiệu Android Studio',
                'Bài 2: Activity và Fragment',
                'Bài 3: UI Components',
                'Bài 4: Intent và Navigation',
                'Bài 5: Data Storage',
                'Bài 6: Network calls với REST API',
                'Bài 7: Threading và Background Tasks',
                'Bài 8: Publishing ứng dụng',
            ],
        ];

        // Get all courses
        $courses = Course::all();

        foreach ($courses as $course) {
            // Create 5-8 lessons per course
            $lessonCount = rand(5, 8);
            
            // Find matching lesson titles or use default
            $titles = $lessonTitles[$course->title] ?? null;
            
            for ($i = 1; $i <= $lessonCount; $i++) {
                // Alternate between video and text lessons
                $type = $i % 2 == 0 ? 'text' : 'video';
                
                $lesson = new Lesson();
                $lesson->course_id = $course->id;
                
                // Use predefined titles if available, otherwise generate with course type
                if ($titles && isset($titles[$i - 1])) {
                    $lesson->title = $titles[$i - 1];
                } else {
                    $lesson->title = 'Bài ' . $i . ': ' . $faker->sentence(4);
                }
                
                $lesson->order = $i;
                
                if ($type === 'video') {
                    $lesson->type = 'video';
                    $lesson->video_url = $videoUrls[rand(0, count($videoUrls) - 1)];
                    $lesson->content = null;
                } else {
                    $lesson->type = 'text';
                    $lesson->video_url = null;
                    // Generate relevant text content
                    $lesson->content = $faker->paragraphs(3, true);
                }
                
                $lesson->save();
            }

            echo "✓ Tạo {$lessonCount} bài học cho khóa: {$course->title}\n";
        }

        echo "\n✅ LessonSeeder hoàn thành!\n";
    }
}
