<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->string('source', 16)->default('user')->after('status');
        });

        DB::table('votes')
            ->where('voter_email', 'like', 'admin+%@votes.nissaawards.local')
            ->update(['source' => 'admin']);
    }

    public function down(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};