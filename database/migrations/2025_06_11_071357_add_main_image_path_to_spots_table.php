<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('spots', 'main_image_path')) {
            Schema::table('spots', function (Blueprint $table) {
                $table->string('main_image_path')->nullable()->after('menu_items');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('spots', 'main_image_path')) {
            Schema::table('spots', function (Blueprint $table) {
                $table->dropColumn('main_image_path');
            });
        }
    }
};
