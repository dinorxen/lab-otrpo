<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class FriendController extends Controller
{
    public function store(User $user)
    {
        $currentUser = auth()->user();

        abort_if($currentUser->id === $user->id, 403);

        DB::transaction(function () use ($currentUser, $user) {
            $this->lockFriendship($currentUser, $user);
            $currentUser->friends()->syncWithoutDetaching([$user->id]);
        }, 3);

        return back()->with('success', 'Друг добавлен');
    }

    public function destroy(User $user)
    {
        $currentUser = auth()->user();

        DB::transaction(function () use ($currentUser, $user) {
            $this->lockFriendship($currentUser, $user);
            $currentUser->friends()->detach($user->id);
        }, 3);

        return back()->with('success', 'Друг удалён');
    }

    private function lockFriendship(User $user, User $friend): void
    {
        // Both directions use the same lock.
        User::query()->whereKey(min($user->id, $friend->id))->lockForUpdate()->firstOrFail();
    }
}