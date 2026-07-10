<?php

namespace App\Providers;

use App\Models\Tag;
use App\Services\Navigation\SidebarNavigationService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 既存Bladeで共通利用しているカテゴリ一覧を全ビューへ共有します。
        View::composer('*', function ($view) {
            $view->with('categories', Tag::all());
        });

        // サイドバーだけに必要な階層データは専用Serviceで組み立てます。
        View::composer('components.sidebar', function ($view) {
            $view->with(app(SidebarNavigationService::class)->data());
        });
    }
}
