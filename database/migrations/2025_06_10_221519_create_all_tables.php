<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genres', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('spots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('address', 255)->nullable();
            $table->string('city')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('tel', 20)->nullable();
            $table->string('access', 255)->nullable();
            $table->string('parking', 100)->nullable();
            $table->string('website', 255)->nullable();
            $table->string('instagram', 255)->nullable();
            $table->string('open_hours', 100)->nullable();
            $table->string('holidays', 100)->nullable();
            $table->json('facilities')->nullable();
            $table->json('available_times')->nullable();
            $table->json('payment_methods')->nullable();
            $table->json('menu_items')->nullable();
            $table->string('main_image_path')->nullable();
            $table->foreignId('genre_id')->constrained()->restrictOnDelete();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
        });

        Schema::create('spot_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spot_id')->constrained()->cascadeOnDelete();
            $table->string('image_path');
            $table->string('category', 50)->nullable();
            $table->string('thumbnail_path_s')->nullable();
            $table->string('thumbnail_path_m')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('spot_menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spot_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->timestamps();
        });

        Schema::create('spot_tag', function (Blueprint $table) {
            $table->foreignId('spot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['spot_id', 'tag_id']);
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('spot_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('rating');
            $table->text('comment')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
        });

        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('spot_id')->constrained()->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['user_id', 'spot_id']);
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('email', 150);
            $table->text('content');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('deletion_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('spot_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('review_id')->nullable()->constrained()->cascadeOnDelete();
            $table->text('reason');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deletion_requests');
        Schema::dropIfExists('inquiries');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('spot_tag');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('spot_menu_items');
        Schema::dropIfExists('spot_images');
        Schema::dropIfExists('spots');
        Schema::dropIfExists('genres');
    }
};
