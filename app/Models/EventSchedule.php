<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventSchedule extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function booted(): void
    {
        $forget = function (self $schedule): void {
            \Illuminate\Support\Facades\Cache::forget('components.event_schedules.'.$schedule->edition_id);
            \Illuminate\Support\Facades\Cache::forget('layout.shared_data');
        };

        static::saved($forget);
        static::deleted($forget);
    }

    public function edition()
    {
        return $this->belongsTo(Edition::class);
    }
}
