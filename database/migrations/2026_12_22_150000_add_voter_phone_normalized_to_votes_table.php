<?php

use App\Support\VotePhone;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->string('voter_phone_normalized', 32)->nullable()->after('voter_phone');
            $table->index(['edition_id', 'voter_phone_normalized', 'source'], 'votes_edition_phone_source_idx');
        });

        DB::table('votes')
            ->whereNotNull('voter_phone')
            ->orderBy('id')
            ->chunkById(200, function ($votes) {
                foreach ($votes as $vote) {
                    DB::table('votes')
                        ->where('id', $vote->id)
                        ->update([
                            'voter_phone_normalized' => VotePhone::normalize($vote->voter_phone),
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->dropIndex('votes_edition_phone_source_idx');
            $table->dropColumn('voter_phone_normalized');
        });
    }
};