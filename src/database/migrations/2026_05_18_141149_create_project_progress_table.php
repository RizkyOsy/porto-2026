<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('project_progresses')) {
            Schema::create('project_progresses', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->unsignedTinyInteger('progress')->default(0);
                $table->string('status')->default('planning');
                $table->string('icon')->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            return;
        }

        Schema::table('project_progresses', function (Blueprint $table) {
            if (! Schema::hasColumn('project_progresses', 'title')) {
                $table->string('title')->after('id');
            }

            if (! Schema::hasColumn('project_progresses', 'slug')) {
                $table->string('slug')->unique()->after('title');
            }

            if (! Schema::hasColumn('project_progresses', 'description')) {
                $table->text('description')->nullable()->after('slug');
            }

            if (! Schema::hasColumn('project_progresses', 'progress')) {
                $table->unsignedTinyInteger('progress')->default(0)->after('description');
            }

            if (! Schema::hasColumn('project_progresses', 'status')) {
                $table->string('status')->default('planning')->after('progress');
            }

            if (! Schema::hasColumn('project_progresses', 'icon')) {
                $table->string('icon')->nullable()->after('status');
            }

            if (! Schema::hasColumn('project_progresses', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('icon');
            }

            if (! Schema::hasColumn('project_progresses', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0)->after('is_active');
            }

            if (! Schema::hasColumn('project_progresses', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }

            if (! Schema::hasColumn('project_progresses', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        //
    }
};