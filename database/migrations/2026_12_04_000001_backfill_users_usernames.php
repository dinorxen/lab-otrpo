<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->whereNull('username')->select('id')->chunkById(100, function ($users) {
            foreach ($users as $user) {
                $base = 'user-'.$user->id;
                $username = $base;

                for ($suffix = 2; DB::table('users')->where('username', $username)->exists(); $suffix++) {
                    $username = $base.'-'.$suffix;
                }

                DB::table('users')->where('id', $user->id)->whereNull('username')->update(['username' => $username]);
            }
        });
    }

    public function down(): void
    {
        // Keep generated usernames because users may already be using their links.
    }
};
