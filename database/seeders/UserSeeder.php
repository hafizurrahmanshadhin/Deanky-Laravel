<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['role' => 'admin']);
        $moderatorRole = Role::firstOrCreate(['role' => 'moderator']);
        $editorRole = Role::firstOrCreate(['role' => 'editor']);
        $userRole = Role::firstOrCreate(['role' => 'user']);

        User::create([
            'name' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('12345678'),
            'role_id' => $adminRole->id,
            'status' => 'active',
        ]);

        User::create([
            'name' => 'moderator',
            'email' => 'moderator@moderator.com',
            'password' => Hash::make('12345678'),
            'role_id' => $moderatorRole->id,
            'status' => 'active',
        ]);

        User::create([
            'name' => 'editor',
            'email' => 'editor@editor.com',
            'password' => Hash::make('12345678'),
            'role_id' => $editorRole->id,
            'status' => 'active',
        ]);

        User::create([
            'name' => 'user',
            'email' => 'user@user.com',
            'password' => Hash::make('12345678'),
            'role_id' => $userRole->id,
            'status' => 'active',
        ]);
    }
}
