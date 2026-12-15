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
                        <span class="text-muted">
                            ({{ $user->username }})
                        </span>
                    @endif
                </div>

                <div class="d-flex gap-2">

                    <a class="btn btn-outline-primary"
                       href="{{ $user->username
                           ? route('users.countries', $user)
                           : route('users.countries.id', $user) }}">
                        Страны
                    </a>

                    @auth
                        @if (auth()->id() !== $user->id && $user->username)

                            @if (auth()->user()->friends->contains($user->id))

                                <form method="POST"
                                      action="{{ route('friends.destroy', $user->username) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-outline-danger" type="submit">
                                        Удалить из друзей
                                    </button>
                                </form>

                            @else

                                <form method="POST"
                                      action="{{ route('friends.store', $user->username) }}">
                                    @csrf

                                    <button class="btn btn-outline-success" type="submit">
                                        Добавить в друзья
                                    </button>
                                </form>

                            @endif

                        @endif
                    @endauth

                </div>
            </li>
        @empty
            <li class="list-group-item">
                Пользователей пока нет.
            </li>
        @endforelse
    </ul>
@endsection