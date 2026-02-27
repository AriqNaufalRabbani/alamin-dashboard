<?php

namespace App\Providers;

use App\Models\Menu;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('*', function ($view) {

        $menus = Menu::query()
            ->leftJoin('menu_groups as g', 'menus.group_id', '=', 'g.id')
            ->where('menus.is_active', true)
            ->whereNull(['menus.deleted_at'])
            ->orderByRaw('g.sort ASC NULLS LAST')
            ->orderBy('menus.level')
            ->orderBy('menus.sort')
            ->select('menus.*', 'g.name as group_name')
            ->get()
            ->groupBy('group_name');

        $view->with('sidebarMenus', $menus);
    });
    }
}
