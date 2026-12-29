<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Seed default admin accounts.
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => '123456',
                'full_name' => 'Quản trị viên',
                'email' => 'admin@thltw.local',
                'role' => 'admin',
                'status' => 1,
            ]
        );
    }
}
