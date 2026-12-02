<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed furniture shop users (Admin and Members).
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Quản trị viên Nội Thất',
                'email' => 'admin@noithat.vn',
                'phone' => '0901234567',
                'address' => '120 Nguyễn Thị Minh Khai, Quận 3, TP.HCM',
                'role' => 'admin',
                'is_active' => true,
                'password' => Hash::make('Admin@123'),
            ],
            [
                'name' => 'Đặng Vũ Thành Phát',
                'email' => 'phat@noithat.vn',
                'phone' => '0912345678',
                'address' => '45 Lê Văn Việt, TP. Thủ Đức, TP.HCM',
                'role' => 'member',
                'is_active' => true,
                'password' => Hash::make('Password@123'),
            ],
            [
                'name' => 'Lê Duy Kha',
                'email' => 'kha@noithat.vn',
                'phone' => '0923456789',
                'address' => '88 Võ Văn Ngân, TP. Thủ Đức, TP.HCM',
                'role' => 'member',
                'is_active' => true,
                'password' => Hash::make('Password@123'),
            ],
            [
                'name' => 'Nguyễn Minh Anh',
                'email' => 'minhanh@gmail.com',
                'phone' => '0934567890',
                'address' => '210 Hai Bà Trưng, Quận 1, TP.HCM',
                'role' => 'member',
                'is_active' => true,
                'password' => Hash::make('Password@123'),
            ],
            [
                'name' => 'Trần Hoàng Nam',
                'email' => 'hoangnam@gmail.com',
                'phone' => '0945678901',
                'address' => '15 Phan Xích Long, Phú Nhuận, TP.HCM',
                'role' => 'member',
                'is_active' => true,
                'password' => Hash::make('Password@123'),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                array_merge($user, ['email_verified_at' => now()])
            );
        }
    }
}
