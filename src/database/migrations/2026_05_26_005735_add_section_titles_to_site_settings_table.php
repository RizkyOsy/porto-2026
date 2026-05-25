<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('site_settings', 'skills_badge')) {
                $table->string('skills_badge')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'skills_title')) {
                $table->string('skills_title')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'skills_subtitle')) {
                $table->text('skills_subtitle')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'projects_title')) {
                $table->string('projects_title')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'projects_subtitle')) {
                $table->text('projects_subtitle')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'progress_badge')) {
                $table->string('progress_badge')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'progress_title')) {
                $table->string('progress_title')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'progress_subtitle')) {
                $table->text('progress_subtitle')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'contact_title')) {
                $table->string('contact_title')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'contact_subtitle')) {
                $table->text('contact_subtitle')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table) {
            $columns = [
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
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('site_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};