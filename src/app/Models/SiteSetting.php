<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'page_title',
        'site_name',
        'owner_name',
        'short_name',
        'role',
        'logo_icon',

        'hero_badge',
        'hero_title_prefix',
        'hero_highlight',
        'hero_description',

        'primary_button_text',
        'primary_button_url',
        'secondary_button_text',
        'secondary_button_url',

        'hire_button_text',
        'hire_button_url',

        'terminal_command',
        'code_name',
        'code_role',
        'code_stack',
        'code_focus',
        'code_status',

        'skills_badge',
        'skills_title',
        'skills_subtitle',

        'projects_title',
        'projects_subtitle',

        'progress_badge',
        'progress_title',
        'progress_subtitle',

        'contact_title',
        'contact_subtitle',

        'empty_skill_title',
        'empty_skill_description',
        'empty_project_title',
        'empty_project_description',
        'empty_progress_title',
        'empty_progress_description',
        'empty_contact_title',
        'empty_contact_description',
        'empty_service_title',

        'footer_brand',
        'footer_description',
        'copyright_text',
    ];

    public static function defaultData(): array
    {
        return [
            'page_title' => 'Rizky Portfolio - Fullstack Web Developer',
            'site_name' => 'Rizky Portfolio',
            'owner_name' => 'Muhamad Rizky Khairussalam',
            'short_name' => 'Rizky',
            'role' => 'Fullstack Web Developer',
            'logo_icon' => '</>',

            'hero_badge' => '💻 Fullstack Web Developer',
            'hero_title_prefix' => "Hi, I'm",
            'hero_highlight' => 'Rizky',
            'hero_description' => 'Saya adalah Fullstack Web Developer yang fokus membangun website modern, responsive, dan user friendly menggunakan Laravel, MySQL, dan JavaScript.',

            'primary_button_text' => 'View Projects',
            'primary_button_url' => '#projects',
            'secondary_button_text' => 'Contact Me',
            'secondary_button_url' => '#contact',

            'hire_button_text' => 'Hire Me',
            'hire_button_url' => 'https://wa.me/6289509452079',

            'terminal_command' => '$ php artisan portfolio:about',
            'code_name' => 'Muhamad Rizky',
            'code_role' => 'Fullstack Developer',
            'code_stack' => 'Laravel | MySQL | JavaScript',
            'code_focus' => 'Modern Web Development',
            'code_status' => 'Available for Hire 🚀',

            'skills_badge' => '🚀 Tech Stack',
            'skills_title' => 'Skills & Technologies',
            'skills_subtitle' => 'Teknologi yang saya gunakan untuk membangun aplikasi web modern.',

            'projects_title' => 'My Projects',
            'projects_subtitle' => 'Beberapa project yang pernah saya buat.',

            'progress_badge' => '📊 Project Progress',
            'progress_title' => 'Current Progress',
            'progress_subtitle' => 'Progress project yang sedang atau pernah saya kerjakan.',

            'contact_title' => 'Contact Me',
            'contact_subtitle' => 'Hubungi saya melalui platform berikut.',

            'empty_skill_title' => 'Belum ada skill',
            'empty_skill_description' => 'Data skill belum tersedia. Silakan tambah melalui halaman admin.',

            'empty_project_title' => 'Belum ada project',
            'empty_project_description' => 'Project belum tersedia. Silakan tambah data project melalui halaman admin.',

            'empty_progress_title' => 'Belum ada progress',
            'empty_progress_description' => 'Data progress belum tersedia. Silakan tambah melalui halaman admin.',

            'empty_contact_title' => 'Belum ada contact',
            'empty_contact_description' => 'Data contact belum tersedia. Silakan tambah melalui halaman admin.',

            'empty_service_title' => 'Belum ada service',

            'footer_brand' => 'Rizky Portfolio',
            'footer_description' => 'Fullstack Web Developer yang fokus membangun website modern dan responsive.',
            'copyright_text' => '© 2026 Rizky Portfolio. All rights reserved.',
        ];
    }
}