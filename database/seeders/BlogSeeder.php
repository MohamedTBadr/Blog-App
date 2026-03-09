<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Blog;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = User::all();
        
        $categories = Category::all();

        $blogs = Blog::factory()->count(100)->make();

        foreach ($blogs as $blog) {
            $blog->user()->associate($users->random());
            $blog->category()->associate($categories->random());
            $blog->save();
        }
    }
}
