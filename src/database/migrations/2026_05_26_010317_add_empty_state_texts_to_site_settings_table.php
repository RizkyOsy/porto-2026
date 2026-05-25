<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('site_settings', 'empty_skill_title')) {
                $table->string('empty_skill_title')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'empty_skill_description')) {
                $table->text('empty_skill_description')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'empty_project_title')) {
                $table->string('empty_project_title')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'empty_project_description')) {
                $table->text('empty_project_description')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'empty_progress_title')) {
                $table->string('empty_progress_title')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'empty_progress_description')) {
                $table->text('empty_progress_description')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'empty_contact_title')) {
                $table->string('empty_contact_title')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'empty_contact_description')) {
                $table->text('empty_contact_description')->nullable();
            }

            if (! Schema::hasColumn('site_settings', 'empty_service_title')) {
                $table->string('empty_service_title')->nullable();
            }
        });

        DB::table('site_settings')->whereNull('empty_skill_title')->update([
            'empty_skill_title' => 'Belum ada skill',
        ]);

        DB::table('site_settings')->whereNull('empty_skill_description')->update([
            'empty_skill_description' => 'Data skill belum tersedia. Silakan tambah melalui halaman admin.',
        ]);

        DB::table('site_settings')->whereNull('empty_project_title')->update([
            'empty_project_title' => 'Belum ada project',
        ]);

        DB::table('site_settings')->whereNull('empty_project_description')->update([
            'empty_project_description' => 'Project belum tersedia. Silakan tambah data project melalui halaman admin.',
        ]);

        DB::table('site_settings')->whereNull('empty_progress_title')->update([
            'empty_progress_title' => 'Belum ada progress',
        ]);

        DB::table('site_settings')->whereNull('empty_progress_description')->update([
            'empty_progress_description' => 'Data progress belum tersedia. Silakan tambah melalui halaman admin.',
        ]);

        DB::table('site_settings')->whereNull('empty_contact_title')->update([
            'empty_contact_title' => 'Belum ada contact',
        ]);

        DB::table('site_settings')->whereNull('empty_contact_description')->update([
            'empty_contact_description' => 'Data contact belum tersedia. Silakan tambah melalui halaman admin.',
        ]);

        DB::table('site_settings')->whereNull('empty_service_title')->update([
            'empty_service_title' => 'Belum ada service',
        ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table) {
            $columns = [
                'empty_skill_title',
                'empty_skill_description',
                'empty_project_title',
                'empty_project_description',
                'empty_progress_title',
                'empty_progress_description',
                'empty_contact_title',
                'empty_contact_description',
                'empty_service_title',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('site_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};