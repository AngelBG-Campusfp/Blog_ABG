<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // 10 usuarios
        User::factory(10)->create()->each(function ($user) {
            // 3 posts por usuario
            Post::factory(3)->create(['user_id' => $user->id])
                ->each(function ($post) {
                    // 0 a 6 comentarios por post
                    Comment::factory(rand(0, 6))->create(['post_id' => $post->id]);
                });
        });
    }
}
