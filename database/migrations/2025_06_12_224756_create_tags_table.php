<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tags')) {
            Schema::create('tags', function (Blueprint $table) {
                $table->id();
                $table->string('name', 50)->unique();
                $table->string('slug', 120)->nullable()->unique();
                $table->string('category', 50)->default('その他');
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            return;
        }

        Schema::table('tags', function (Blueprint $table) {
            if (!Schema::hasColumn('tags', 'slug')) {
                $table->string('slug', 120)->nullable()->unique()->after('name');
            }

            if (!Schema::hasColumn('tags', 'category')) {
                $table->string('category', 50)->default('その他')->after('slug');
            }

            if (!Schema::hasColumn('tags', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0)->after('category');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('tags')) {
            return;
        }

        Schema::table('tags', function (Blueprint $table) {
            foreach (['sort_order', 'category', 'slug'] as $column) {
                if (Schema::hasColumn('tags', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
