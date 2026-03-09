<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\User;
use App\Models\Blog;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = User::all();
        $blogs = Blog::all();
        $comments = Comment::factory()->count(100)->make();

        foreach ($comments as $comment) {
            $comment->user()->associate($users->random());
            $comment->blog()->associate($blogs->random());
            $comment->save();
        }
    }
}
