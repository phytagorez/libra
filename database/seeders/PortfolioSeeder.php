<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Experience;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Masukkan data asli kamu di sini
        Project::create([
            'title' => 'Telegram Reminder Bot',
            'slug' => 'telegram-reminder-bot',
            'description' => 'Sistem bot pengingat otomatis menggunakan Python dan PostgreSQL.',
            'tech_stack' => 'Python, PostgreSQL, Docker',
            'github_link' => 'https://github.com/phytagorez'
        ]);

        Experience::create([
            'title' => 'Information Technology Student',
            'organization' => 'Universitas Jember',
            'period' => 'Ongoing',
            'description' => 'Fokus pada Software Engineering dan Jaringan.',
            'type' => 'education'
        ]);
    }
}