<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Like;
use App\Models\User;
use App\Models\Blog;

class LikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = User::all();
        $blogs = Blog::all();
        $likes = Like::factory()->count(100)->make();

        foreach ($likes as $like) {
            $like->user()->associate($users->random());
            $like->blog()->associate($blogs->random());
            $like->save();
        }
    }
}
