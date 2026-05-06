<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Vietnamese IT course titles
     */
    private static array $courseTitles = [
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

    /**
     * Vietnamese IT course descriptions
     */
    private static array $courseDescriptions = [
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

    /**
     * Local course images from public/images/courses/
     */
    private static array $courseImages = [
        '/images/courses/1.jpg',
        '/images/courses/2.jpg',
        '/images/courses/3.jpg',
        '/images/courses/4.jpg',
        '/images/courses/5.jpg',
        '/images/courses/6.jpg',
        '/images/courses/7.jpg',
        '/images/courses/8.jpg',
        '/images/courses/9.jpg',
        '/images/courses/10.jpg',
    ];

    /**
     * Counter for sequential image assignment
     */
    private static int $imageCounter = 0;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Get image sequentially from array (0, 1, 2, ... 9, then repeat)
        $imageIndex = self::$imageCounter % count(self::$courseImages);
        $selectedImage = self::$courseImages[$imageIndex];
        self::$imageCounter++;

        return [
            'instructor_id' => User::where('role', 'instructor')->inRandomOrder()->first()->id ?? User::factory()->instructor(),
            'title' => fake()->randomElement(self::$courseTitles),
            'description' => fake()->randomElement(self::$courseDescriptions),
            'price' => fake()->randomElement([199000, 249000, 299000, 349000, 399000, 499000, 599000, 699000, 799000, 899000, 999000, 1099000, 1199000, 1299000, 1399000, 1499000, 1599000, 1699000, 1799000, 1899000, 1999000]),
            'image_url' => $selectedImage,
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
        ];
    }

    /**
     * Indicate that the course is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }

    /**
     * Indicate that the course is archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'archived',
        ]);
    }
}
