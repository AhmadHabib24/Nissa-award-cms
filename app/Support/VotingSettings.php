<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class VotingSettings
{
    public const KEY = 'website_voting_public';

    public static function isPublicVisible(): bool
    {
        $value = Cache::remember('setting.'.self::KEY, now()->addMinutes(10), function () {
            return Setting::query()->where('key', self::KEY)->value('value');
        });

        if ($value === null) {
            return true;
        }

        return $value === '1' || $value === 'true' || $value === 'on';
    }

    public static function setPublicVisible(bool $visible): void
    {
        Setting::query()->updateOrCreate(
            ['key' => self::KEY],
            ['value' => $visible ? '1' : '0']
        );

        Cache::forget('setting.'.self::KEY);
        Cache::forget('layout.shared_data');
        Cache::forget('home.static_data');
    }
}