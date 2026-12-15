<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('friend_user')->insertOrIgnoreUsing(
            ['user_id', 'friend_id', 'created_at', 'updated_at'],
            DB::table('friend_user')
                ->select('friend_id', 'user_id', 'created_at', 'updated_at')
                ->whereColumn('user_id', '!=', 'friend_id')
        );
    }

    public function down(): void
    {
        // Existing and restored friendships are kept when rolling back.
    }
};
