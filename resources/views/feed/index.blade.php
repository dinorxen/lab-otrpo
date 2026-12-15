@extends('layouts.app')

@section('title', 'Лента друзей')

@section('content')
    <div class="col-lg-9 mx-auto">
        <h1 class="mb-4">Лента друзей</h1>

        @forelse ($activities as $activity)
            <article class="card mb-3">
                <div class="card-body d-flex gap-3">
                    <span class="rounded-circle bg-primary text-white p-2 align-self-start text-center"
                          style="min-width: 2.5rem" aria-hidden="true">{{ mb_strtoupper(mb_substr($activity->user->name, 0, 1)) }}</span>
                    <div class="flex-grow-1 text-break">
                        <time class="small text-muted float-end ms-2" datetime="{{ $activity->created_at->toAtomString() }}">
                            {{ $activity->created_at->format('d.m.Y H:i') }}
                        </time>
                        <strong>{{ $activity->user->name }}</strong>
                        @if ($activity->action === 'friend_added')
                            добавил в друзья
                            @if ($activity->friend_id === auth()->id())
                                вас
                            @else
                                <a href="{{ route('users.countries.id', $activity->friend) }}">{{ $activity->friend->name }}</a>
                            @endif
                        @elseif ($activity->action === 'fact_added')
                            добавил исторический факт о стране
                            <a href="{{ route('countries.show', $activity->country) }}#fact-{{ $activity->fact_id }}">{{ $activity->country->name }}</a>
                            <p class="mt-2 mb-0 border-start border-primary ps-3">
                                <b>{{ abs($activity->fact->year) }} г.{{ $activity->fact->year < 0 ? ' до н. э.' : '' }}</b>
                                {{ Str::limit($activity->fact->text, 200) }}
                            </p>
                        @else
                            {{ $activity->action === 'country_created' ? 'добавил страну' : 'отредактировал страну' }}
                            <a href="{{ route('countries.show', $activity->country) }}">{{ $activity->country->name }}</a>
                            @if ($activity->action === 'country_created')
                                <p class="mt-2 mb-0 text-muted">{{ Str::limit($activity->country->description, 200) }}</p>
                            @endif
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <p>Пока нет новостей от друзей. <a href="{{ route('users.index') }}">Найти друзей</a></p>
        @endforelse

        <nav class="d-flex justify-content-between">
            @if ($activities->previousPageUrl())
                <a href="{{ $activities->previousPageUrl() }}">← Новее</a>
            @endif
            @if ($activities->hasMorePages())
                <a class="ms-auto" href="{{ $activities->nextPageUrl() }}">Старее →</a>
            @endif
        </nav>
    </div>
@endsection
