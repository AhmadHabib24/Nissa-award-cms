<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Edition extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Edition shown on the homepage (hero, event breakdown, votes context).
     * Latest non-completed year that is enabled for the homepage.
     */
    public static function currentForSite(): ?self
    {
        return static::query()
            ->where('is_active', true)
            ->whereIn('status', ['active', 'upcoming'])
            ->orderByDesc('year')
            ->first();
    }

    protected static function booted(): void
    {
        static::saving(function (self $edition): void {
            if ($edition->status === 'completed') {
                $edition->is_active = false;
            }
        });

        static::saved(fn () => \Illuminate\Support\Facades\Cache::forget('layout.shared_data'));
        static::deleted(fn () => \Illuminate\Support\Facades\Cache::forget('layout.shared_data'));
    }
}
