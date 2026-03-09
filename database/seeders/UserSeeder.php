<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $roles = Role::all();
        $users = User::factory()->count(10)->make();

        foreach ($users as $user) {
            $user->role()->associate($roles->random());
            $user->save();
        }
    }
}
