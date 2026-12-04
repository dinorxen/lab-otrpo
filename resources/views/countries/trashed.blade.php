@extends('layouts.app')

@section('title', 'Удалённые страны')

@section('content')
    <h1 class="mb-4">Удалённые страны</h1>
    <ul class="list-group">
        @forelse ($countries as $country)
            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong>{{ $country->name }}</strong>
                    @if ($country->user?->username)
                        <a class="ms-2" href="{{ route('users.countries', $country->user) }}">{{ $country->user->username }}</a>
                    @endif
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @include('countries._trash-actions')
                </div>
            </li>
        @empty
            <li class="list-group-item">Корзина пуста.</li>
        @endforelse
    </ul>
@endsection
