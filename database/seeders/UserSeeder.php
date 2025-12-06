<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin Teropong Gowa',
            'email' => 'admin@teropong-gowa.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'bio' => 'Administrator website Teropong Gowa',
            'email_verified_at' => now(),
        ]);

        // Create Editor User
        User::create([
            'name' => 'Editor Berita',
            'email' => 'editor@teropong-gowa.com',
            'password' => Hash::make('password'),
            'role' => 'editor',
            'bio' => 'Editor berita Teropong Gowa',
            'email_verified_at' => now(),
        ]);

        // Create Author Users
        $authors = [
            [
                'name' => 'Ahmad Journalist',
                'email' => 'ahmad@teropong-gowa.com',
                'bio' => 'Jurnalis senior dengan pengalaman 10 tahun di bidang politik dan pemerintahan',
            ],
            [
                'name' => 'Siti Reporter',
                'email' => 'siti@teropong-gowa.com',
                'bio' => 'Reporter muda yang fokus pada isu ekonomi dan bisnis lokal',
            ],
            [
                'name' => 'Budi Writer',
                'email' => 'budi@teropong-gowa.com',
                'bio' => 'Penulis yang mengkhususkan diri pada budaya dan tradisi Gowa',
            ],
        ];

        foreach ($authors as $author) {
            User::create([
                'name' => $author['name'],
                'email' => $author['email'],
                'password' => Hash::make('password'),
                'role' => 'author',
                'bio' => $author['bio'],
                'email_verified_at' => now(),
            ]);
        }

        // Create additional sample users for testing
        User::factory(10)->create([
            'role' => 'author',
        ]);
    }
}
