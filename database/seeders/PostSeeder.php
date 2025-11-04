<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo 10 bài viết mẫu
        for ($i = 1; $i <= 10; $i++) {
            Post::create([
                'title' => "Bài viết mẫu số $i",
                'content' => "Đây là nội dung chi tiết của bài viết mẫu số $i. " .
                    "Nó được tạo tự động bằng seeder để kiểm thử giao diện và dữ liệu. " .
                    Str::random(20),
            ]);
        }
    }
}
