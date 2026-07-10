<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Spot;
use App\Models\User;
use App\Services\Navigation\SidebarNavigationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarNavigationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_area_navigation_keeps_regions_and_only_shows_prefectures_and_cities_with_posts(): void
    {
        $user = User::factory()->create();
        $genre = Genre::create(['name' => 'カフェ']);

        Spot::create([
            'user_id' => $user->id,
            'genre_id' => $genre->id,
            'name' => '東京の親子カフェ',
            'address' => '東京都世田谷区玉川1-14-1',
            'city' => '世田谷区',
            'is_deleted' => false,
        ]);

        Spot::create([
            'user_id' => $user->id,
            'genre_id' => $genre->id,
            'name' => '京都の親子ランチ',
            'address' => '京都府京都市下京区烏丸通塩小路下ル東塩小路町901',
            'is_deleted' => false,
        ]);

        $areas = collect(app(SidebarNavigationService::class)->data()['sidebarAreas'])->keyBy('name');

        $this->assertTrue($areas->has('東北'));
        $this->assertSame([], $areas->get('東北')['prefectures']);

        $tokyo = collect($areas->get('関東')['prefectures'])->firstWhere('name', '東京都');
        $this->assertNotNull($tokyo);
        $this->assertContains('世田谷区', $tokyo['cities']);
        $this->assertNull(collect($areas->get('東北')['prefectures'])->firstWhere('name', '青森県'));

        $kyoto = collect($areas->get('近畿')['prefectures'])->firstWhere('name', '京都府');
        $this->assertNotNull($kyoto);
        $this->assertContains('京都市', $kyoto['cities']);
    }
}