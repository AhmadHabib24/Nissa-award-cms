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
     * Latest year among editions marked active in admin.
     */
    public static function currentForSite(): ?self
    {
        return static::query()
            ->where('is_active', true)
            ->orderByDesc('year')
            ->first();
    }

    protected static function booted(): void
    {
        static::saved(fn () => \Illuminate\Support\Facades\Cache::forget('layout.shared_data'));
        static::deleted(fn () => \Illuminate\Support\Facades\Cache::forget('layout.shared_data'));
    }
}
