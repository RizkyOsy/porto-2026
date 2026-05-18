<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('contacts')) {
            Schema::create('contacts', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('icon')->nullable();
                $table->string('url');
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            return;
        }

        Schema::table('contacts', function (Blueprint $table) {
            if (! Schema::hasColumn('contacts', 'name')) {
                $table->string('name')->after('id');
            }

            if (! Schema::hasColumn('contacts', 'icon')) {
                $table->string('icon')->nullable()->after('name');
            }

            if (! Schema::hasColumn('contacts', 'url')) {
                $table->string('url')->nullable()->after('icon');
            }

            if (! Schema::hasColumn('contacts', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('url');
            }

            if (! Schema::hasColumn('contacts', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        //
    }
};