<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_settings')) {
            return;
        }

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            $table->string('page_title')->default('Rizky Portfolio - Fullstack Web Developer');
            $table->string('site_name')->default('Rizky Portfolio');
            $table->string('owner_name')->default('Muhamad Rizky Khairussalam');
            $table->string('short_name')->default('Rizky');
            $table->string('role')->default('Fullstack Web Developer');
            $table->string('logo_icon')->default('</>');

            $table->string('hero_badge')->default('💻 Fullstack Web Developer');
            $table->string('hero_title_prefix')->default("Hi, I'm");
            $table->string('hero_highlight')->default('Rizky');
            $table->text('hero_description')->nullable();

            $table->string('primary_button_text')->default('View Projects');
            $table->string('primary_button_url')->default('#projects');
            $table->string('secondary_button_text')->default('Contact Me');
            $table->string('secondary_button_url')->default('#contact');

            $table->string('hire_button_text')->default('Hire Me');
            $table->string('hire_button_url')->default('https://wa.me/6289509452079');

            $table->string('code_name')->default('Muhamad Rizky');
            $table->string('code_role')->default('Fullstack Developer');
            $table->string('code_stack')->default('Laravel | MySQL | JavaScript');
            $table->string('code_focus')->default('Modern Web Development');
            $table->string('code_status')->default('Available for Hire 🚀');

            $table->string('footer_brand')->default('Rizky Portfolio');
            $table->text('footer_description')->nullable();
            $table->string('copyright_text')->default('© 2026 Rizky Portfolio. All rights reserved.');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};