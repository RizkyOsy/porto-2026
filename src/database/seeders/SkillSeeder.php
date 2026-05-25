<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            [
                'title' => 'Laravel Development',
                'icon' => '💻',
                'description' => 'Membangun aplikasi web modern menggunakan Laravel, CRUD, authentication, dan REST API.',
                'level' => 'Advanced',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Frontend UI',
                'icon' => '🎨',
                'description' => 'HTML, CSS, JavaScript untuk desain website modern, clean, dan responsive.',
                'level' => 'Creative',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Filament Admin Panel',
                'icon' => '⚙️',
                'description' => 'Membangun admin panel modern menggunakan Filament untuk mengelola data website secara dinamis.',
                'level' => 'Intermediate',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['title' => $skill['title']],
                $skill
            );
        }
    }
}