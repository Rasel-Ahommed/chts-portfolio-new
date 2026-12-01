<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('pages')->updateOrInsert(
            ['slug' => '/'],
            [
                'name' => 'Home',
                'secs' => null,
                'seo_content' => null,
                'is_default' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        DB::table('pages')->updateOrInsert(
            ['slug' => 'contact'],
            [
                'name' => 'Contact',
                'secs' => null,
                'seo_content' => null,
                'is_default' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        DB::table('pages')->updateOrInsert(
            ['slug' => 'blogs'],
            [
                'name' => 'Blogs',
                'secs' => null,
                'seo_content' => null,
                'is_default' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        DB::table('pages')->updateOrInsert(
            ['slug' => 'about_us'],
            [
                'name' => 'About Us',
                'secs' => null,
                'seo_content' => null,
                'is_default' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }
}
