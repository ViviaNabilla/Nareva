<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::forceCreate([
            'name' => 'Admin Nareva', 'email' => 'admin@nareva.test',
            'password' => 'password', 'role' => 'admin',
        ]);

        // KONSELOR
        User::forceCreate([
            'name' => 'Ayaa', 'email' => 'ayaa@nareva.test', 'password' => 'password',
            'role' => 'konselor', 'specialization' => 'Konselor 1',
            'bio' => 'Aku konselor sebaya yang siap mendengarkan cerita, keluh kesah, dan hal-hal yang ingin kamu sampaikan tanpa menghakimi.',
        ]);
        User::forceCreate([
            'name' => 'Naren', 'email' => 'naren@nareva.test', 'password' => 'password',
            'role' => 'konselor', 'specialization' => 'Konselor 2',
            'bio' => 'Aku siap menjadi teman cerita untuk kamu yang ingin berbagi keluh kesah, mencari sudut pandang baru, atau sekadar butuh seseorang untuk mendengarkan.',
        ]);
    }
}