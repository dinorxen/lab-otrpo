<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()->orderBy('id')->get(['id', 'name', 'username']);

        return view('users.index', compact('users'));
    }

    public function countries(User $user): View
    {
        $countries = $user->countries();

        if (Gate::allows('restore-country')) {
            $countries->withTrashed();
        }

        return view('countries.index', [
            'countries' => $countries->orderBy('id')->get(),
            'owner' => $user,
        ]);
    }
}
