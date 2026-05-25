<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            $table->string('page_title')->nullable();
            $table->string('site_name')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('short_name')->nullable();
            $table->string('role')->nullable();
            $table->string('logo_icon')->nullable();

            $table->string('hero_badge')->nullable();
            $table->string('hero_title_prefix')->nullable();
            $table->string('hero_highlight')->nullable();
            $table->text('hero_description')->nullable();

            $table->string('primary_button_text')->nullable();
            $table->string('primary_button_url')->nullable();
            $table->string('secondary_button_text')->nullable();
            $table->string('secondary_button_url')->nullable();

            $table->string('hire_button_text')->nullable();
            $table->string('hire_button_url')->nullable();

            $table->string('code_name')->nullable();
            $table->string('code_role')->nullable();
            $table->string('code_stack')->nullable();
            $table->string('code_focus')->nullable();
            $table->string('code_status')->nullable();

            $table->string('footer_brand')->nullable();
            $table->text('footer_description')->nullable();
            $table->string('copyright_text')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};