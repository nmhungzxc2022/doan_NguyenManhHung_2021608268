<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Vietnamese male names
     */
    private static array $maleNames = [
        'Nguyễn Minh Quân',
        'Trần Gia Bách',
        'Lê Hoàng Nam',
        'Phạm Đăng Khoa',
        'Hoàng Anh Tú',
        'Vũ Thế Bảo',
        'Đặng Quang Vinh',
        'Bùi Hữu Phước',
        'Đỗ Nhật Huy',
        'Ngô Tuấn Kiệt',
        'Lý Minh Triết',
        'Phan Đình Phong',
    ];

    /**
     * Vietnamese female names
     */
    private static array $femaleNames = [
        'Nguyễn Hà Chi',
        'Trần Mai Anh',
        'Lê Ngọc Diệp',
        'Phạm Thùy Dương',
        'Hoàng Khánh An',
        'Vũ Linh Chi',
        'Đặng Bảo Ngọc',
        'Bùi Tú Uyên',
        'Đỗ Phương Thảo',
        'Ngô Trúc Quỳnh',
        'Lý Nhã Phương',
        'Phan Tuệ Lâm',
        'Trịnh Thiên Kim',
    ];

    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isMale = fake()->boolean();
        $name = $isMale 
            ? fake()->randomElement(self::$maleNames)
            : fake()->randomElement(self::$femaleNames);
        
        return [
            'name' => $name,
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'student',
            'avatar' => '/images/avatar/avatar.jpg',
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the user is an instructor.
     */
    public function instructor(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'instructor',
        ]);
    }

    /**
     * Indicate that the user is an admin.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
