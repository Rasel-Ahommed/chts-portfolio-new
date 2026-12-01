<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admins')->updateOrInsert(
            ['id' => 1],
            [
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'username' => 'admin',
                'email_verified_at' => null,
                'image' => null,
                'password' => '$2y$12$kFrIHGNoR0TpdoOeRd/6QOp4qJ.xlZy1RWeRaXhhlZzQ/Th0ZS52q',
                'remember_token' => null,
                'created_at' => '2026-07-25 12:19:11',
                'updated_at' => '2026-07-25 06:50:49',
            ]
        );
    }
}
