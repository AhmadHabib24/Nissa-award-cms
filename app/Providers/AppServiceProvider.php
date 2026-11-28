<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\Edition;
use App\Models\Setting;
use App\Models\SocialLink;
use Illuminate\Support\Facades\Cache;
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
        \Illuminate\Support\Facades\View::composer('layouts.app', function ($view) {
            $currentRoute = request()->route() ? request()->route()->getName() : null;
            $currentUrl = '/'.request()->path();

            $seo = Cache::remember(
                'layout.seo.'.md5(($currentRoute ?? 'none').'|'.$currentUrl),
                now()->addHour(),
                function () use ($currentRoute, $currentUrl) {
                    return \App\Models\SeoSetting::query()
                        ->where(function ($query) use ($currentRoute, $currentUrl) {
                            if ($currentRoute) {
                                $query->where('route_name', $currentRoute);
                            }
                            $query->orWhere('url', $currentUrl);
                        })
                        ->first();
                }
            );

            $view->with('seo', $seo);
        });

        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $shared = Cache::remember('layout.shared_data', now()->addMinutes(10), function () {
                return [
                    'currentEdition' => Edition::query()
                        ->where('status', 'active')
                        ->where('is_active', true)
                        ->orderByDesc('year')
                        ->first(),
                    'socialLinks' => SocialLink::query()->where('is_active', true)->get(),
                    'settings' => Setting::query()->pluck('value', 'key')->all(),
                    'activeAnnouncement' => Announcement::query()->where('is_active', true)->latest()->first(),
                ];
            });

            $view->with($shared);
        });
    }
}