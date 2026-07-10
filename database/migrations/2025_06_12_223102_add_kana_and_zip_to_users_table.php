<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'kana')) {
                $table->string('kana', 50)->nullable()->after('name');
            }

            if (!Schema::hasColumn('users', 'tel')) {
                $table->string('tel', 15)->nullable()->after('password');
            }

            if (!Schema::hasColumn('users', 'zip')) {
                $table->string('zip', 10)->nullable()->after('tel');
            }

            if (!Schema::hasColumn('users', 'address')) {
                $table->string('address', 255)->nullable()->after('zip');
            }

            if (!Schema::hasColumn('users', 'user_type')) {
                $table->enum('user_type', ['general', 'admin'])->default('general')->after('address');
            }

            if (!Schema::hasColumn('users', 'is_deleted')) {
                $table->boolean('is_deleted')->default(false)->after('user_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['is_deleted', 'user_type', 'address', 'zip', 'tel', 'kana'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
