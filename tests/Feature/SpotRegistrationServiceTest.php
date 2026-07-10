<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Spot;
use App\Models\Tag;
use App\Models\User;
use App\Services\Spot\SpotImageService;
use App\Services\Spot\SpotRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SpotRegistrationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_tag_is_created_with_category_when_spot_is_saved(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('tmp/main.jpg', 'fake image');

        $user = User::factory()->create();
        $genre = Genre::create(['name' => 'カフェ']);

        $spot = app(SpotRegistrationService::class)->create([
            'name' => '親子カフェ',
            'address' => '東京都世田谷区玉川1-14-1',
            'genre_id' => $genre->id,
            'main_image_path' => 'tmp/main.jpg',
            'tags' => ['絵本あり'],
            'tag_categories' => ['絵本あり' => '子ども向け備品'],
        ], $user->id);

        $this->assertDatabaseHas('tags', [
            'name' => '絵本あり',
            'category' => '子ども向け備品',
        ]);
        $this->assertTrue($spot->fresh()->tags->contains('name', '絵本あり'));
    }

    public function test_tag_controller_and_spot_registration_use_same_sort_order_rule(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('tmp/main.jpg', 'fake image');

        $user = User::factory()->create();
        $genre = Genre::create(['name' => 'カフェ']);
        Tag::create([
            'name' => '既存タグ',
            'category' => '設備',
            'sort_order' => 10,
        ]);

        $this->actingAs($user)
            ->postJson(route('tags.store'), [
                'name' => 'ベビーカー入店可',
                'category' => '設備',
            ])
            ->assertOk()
            ->assertJsonPath('sort_order', 20);

        app(SpotRegistrationService::class)->create([
            'name' => '親子カフェ',
            'address' => '東京都世田谷区玉川1-14-1',
            'genre_id' => $genre->id,
            'main_image_path' => 'tmp/main.jpg',
            'tags' => ['おむつ交換台'],
            'tag_categories' => ['おむつ交換台' => '設備'],
        ], $user->id);

        $this->assertDatabaseHas('tags', [
            'name' => 'おむつ交換台',
            'category' => '設備',
            'sort_order' => 30,
        ]);
    }

    public function test_unknown_tag_without_category_is_not_created(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('tmp/main.jpg', 'fake image');

        $user = User::factory()->create();
        $genre = Genre::create(['name' => 'カフェ']);

        $spot = app(SpotRegistrationService::class)->create([
            'name' => '親子カフェ',
            'address' => '東京都世田谷区玉川1-14-1',
            'genre_id' => $genre->id,
            'main_image_path' => 'tmp/main.jpg',
            'tags' => ['カテゴリなしタグ'],
        ], $user->id);

        $this->assertDatabaseMissing('tags', ['name' => 'カテゴリなしタグ']);
        $this->assertCount(0, $spot->fresh()->tags);
    }

    public function test_promoted_main_image_is_deleted_when_spot_registration_fails(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('tmp/main.jpg', 'fake image');

        $user = User::factory()->create();

        try {
            app(SpotRegistrationService::class)->create([
                'address' => '東京都世田谷区玉川1-14-1',
                'genre_id' => 999,
                'main_image_path' => 'tmp/main.jpg',
            ], $user->id);

            $this->fail('Spot registration should fail.');
        } catch (\Throwable) {
            $this->assertDatabaseCount('spots', 0);
            Storage::disk('public')->assertMissing('images/main.jpg');
        }
    }

    public function test_promoted_category_images_are_deleted_when_later_image_promotion_fails(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('tmp/category/gaikan/first.jpg', 'fake image');

        try {
            app(SpotImageService::class)->promoteCategoryImages([
                '外観' => [
                    'tmp/category/gaikan/first.jpg',
                    'tmp/category/gaikan/missing.jpg',
                ],
            ]);

            $this->fail('Category image promotion should fail.');
        } catch (\Throwable) {
            Storage::disk('public')->assertMissing('images/category/gaikan/first.jpg');
        }
    }
}