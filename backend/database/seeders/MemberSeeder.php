<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Seed default member account.
     */
    public function run(): void
    {
        Member::updateOrCreate(
            ['email' => 'an.nguyen@example.com'],
            [
                'full_name' => 'Nguyễn Văn An',
                'password' => '123456',
                'status' => 1,
            ]
        );
    }
}
