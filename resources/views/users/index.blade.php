@extends('layouts.app')

@section('title', 'Пользователи')

@section('content')
    <h1 class="mb-4">Пользователи</h1>
    <ul class="list-group">
        @forelse ($users as $user)
            <li class="list-group-item d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    {{ $user->name }}
                    @if ($user->username)
                        <span class="text-muted">({{ $user->username }})</span>
                    @endif
                </div>
                <a class="btn btn-outline-primary" href="{{ $user->username
                    ? route('users.countries', $user)
                    : route('users.countries.id', $user) }}">Страны</a>
            </li>
        @empty
            <li class="list-group-item">Пользователей пока нет.</li>
        @endforelse
    </ul>
@endsection
