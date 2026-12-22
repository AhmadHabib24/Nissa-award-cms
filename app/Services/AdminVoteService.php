<?php

namespace App\Services;

use App\Models\Nominee;
use App\Models\Vote;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminVoteService
{
    public function addVotes(Nominee $nominee, int $count, ?string $note = null): int
    {
        $count = max(1, min($count, 1000));

        $now = now();
        $rows = [];

        for ($i = 0; $i < $count; $i++) {
            $rows[] = [
                'nominee_id' => $nominee->id,
                'category_id' => $nominee->category_id,
                'edition_id' => $nominee->edition_id,
                'voter_name' => 'Admin added',
                'voter_email' => 'admin+'.$nominee->id.'+'.Str::uuid()->toString().'@votes.nissaawards.local',
                'voter_phone' => null,
                'verification_token' => null,
                'verified_at' => $now,
                'ip_address' => null,
                'status' => 'valid',
                'source' => 'admin',
                'reason' => $note,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::transaction(fn () => Vote::query()->insert($rows));

        Cache::forget('home.static_data');

        return $count;
    }
}