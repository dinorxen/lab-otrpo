<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Facades\DB;

class Friendship extends Pivot
{
    protected $table = 'friend_user';

    public $incrementing = true;

    protected static function booted(): void
    {
        static::creating(function (Friendship $friendship) {
            abort_if(
                $friendship->user_id == $friendship->friend_id,
                403
            );
        });

        static::created(function (Friendship $friendship) {
            Activity::create([
                'user_id' => $friendship->user_id,
                'action' => 'friend_added',
                'friend_id' => $friendship->friend_id,
            ]);

            DB::table('friend_user')->insertOrIgnore([
                'user_id' => $friendship->friend_id,
                'friend_id' => $friendship->user_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        static::deleted(function (Friendship $friendship) {
            DB::table('friend_user')
                ->where('user_id', $friendship->friend_id)
                ->where('friend_id', $friendship->user_id)
                ->delete();
        });
    }
}
