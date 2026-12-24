<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\Edition;
use App\Models\Setting;
use App\Models\SocialLink;
use App\Support\StructuredDataBuilder;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($this->app->environment('production')) {
            $this->app['config']->set('app.debug', false);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useTailwind();

        $shareSiteData = function ($view): void {
            if (array_key_exists('currentEdition', $view->getData())) {
                return;
            }

            $view->with(Cache::remember('layout.shared_data', now()->addMinutes(10), function () {
                return [
                    'currentEdition' => Edition::currentForSite(),
                    'socialLinks' => SocialLink::query()->where('is_active', true)->get(),
                    'settings' => Setting::query()->pluck('value', 'key')->all(),
                    'activeAnnouncement' => Announcement::query()->where('is_active', true)->latest()->first(),
                ];
            }));
        };

        View::composer(['welcome', 'components.event-schedule', 'components.hero-banner'], $shareSiteData);

        View::composer('layouts.app', function ($view) use ($shareSiteData) {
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

            $shareSiteData($view);
            $shared = $view->getData();

            $settings = $shared['settings'] ?? [];
            $pageTitle = ($seo && $seo->title)
                ? $seo->title
                : 'Nissa Awards | Empowering Women';
            $pageDescription = ($seo && $seo->description)
                ? $seo->description
                : 'Nissa Awards celebrates women empowerment, leadership, and innovation. Vote for nominees, partner with us, or join the ceremony.';
            $pageCanonical = ($seo && $seo->canonical_url)
                ? $seo->canonical_url
                : url()->current();
            $agentMarkdownUrl = url()->full().(str_contains(url()->full(), '?') ? '&' : '?').'format=markdown';

            $structuredData = StructuredDataBuilder::graph(
                $settings,
                $shared['socialLinks'] ?? [],
                $pageCanonical,
                $pageTitle,
                $pageDescription,
            );

            $view->with(array_merge($shared, [
                'seo' => $seo,
                'pageTitle' => $pageTitle,
                'pageDescription' => $pageDescription,
                'pageCanonical' => $pageCanonical,
                'agentMarkdownUrl' => $agentMarkdownUrl,
                'structuredData' => $structuredData,
                'contactEmail' => $settings['email'] ?? 'contact@nissaawards.com',
                'contactPhone' => $settings['phone'] ?? '+92 309 7961212',
            ]));
        });
    }
}