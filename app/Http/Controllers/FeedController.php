<?php

namespace App\Http\Controllers;

use App\Models\Activity;

class FeedController extends Controller
{
    public function index()
    {
        $friendIds = auth()->user()->friends()->pluck('users.id');

        $activities = Activity::whereIn('user_id', $friendIds)
            ->where(function ($query) {
                // Не показываем страны из корзины и их факты.
                $query->whereNull('country_id')->orWhereHas('country');
            })
            ->with(['user', 'friend', 'country', 'fact'])
            ->latest()
            ->orderByDesc('id')
            ->simplePaginate(20);

        return view('feed.index', compact('activities'));
    }
}
