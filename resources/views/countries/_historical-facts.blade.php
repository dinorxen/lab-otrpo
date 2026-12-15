@php($factsSection = ($manageFacts ?? false) ? 'saved-country-facts' : 'historical-facts')

<section id="{{ $factsSection }}" class="mt-4" tabindex="-1" aria-labelledby="{{ $factsSection }}-title">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 id="{{ $factsSection }}-title" class="h4 mb-0">
            {{ ($manageFacts ?? false) ? 'Сохранённые факты' : 'Исторические факты' }}
            <span class="badge rounded-pill bg-primary">{{ $country->historicalFacts->count() }}</span>
        </h2>
        @auth
            @unless ($manageFacts ?? false)
                <a class="btn btn-primary" href="{{ route('countries.historical-facts.create', $country) }}">
                    <span aria-hidden="true">＋</span> Добавить исторический факт
                </a>
            @endunless
        @endauth
    </div>

    @forelse ($country->historicalFacts as $fact)
        @php($isFriend = ($friendIds ?? collect())->contains($fact->user_id))

        <article id="fact-{{ $fact->id }}" class="bg-white shadow-sm rounded-3 border-start border-4 p-3 mb-3 {{ $isFriend ? 'border-success' : 'border-primary' }}">
            <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                <h3 class="h5 text-primary mb-0">{{ $fact->year < 0 ? abs($fact->year) . ' г. до н. э.' : $fact->year . ' г.' }}</h3>
                @if ($fact->relationLoaded('user') && $fact->user)
                    <span class="small text-muted ms-auto text-break">{{ $fact->user->name }}</span>
                @endif
                @if ($isFriend)
                    <span class="badge bg-success">Друг</span>
                @endif
            </div>
            <p class="text-break mb-0">{!! nl2br(e($fact->text)) !!}</p>

            @if ($fact->photo_path)
                <img class="img-fluid rounded d-block mt-3" width="480" loading="lazy"
                     src="{{ asset('storage/' . $fact->photo_path) }}" alt="Фото к историческому факту">
            @endif

            @if ($manageFacts ?? false)
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a class="btn btn-outline-primary btn-sm"
                       href="{{ route('countries.historical-facts.edit', [$country, $fact]) }}">Изменить</a>
                    <form method="POST" action="{{ route('countries.historical-facts.destroy', [$country, $fact]) }}"
                          data-confirm="Удалить этот исторический факт?">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm" type="submit">Удалить</button>
                    </form>
                </div>
            @endif
        </article>
    @empty
        <p class="text-muted mb-0">Исторических фактов пока нет.</p>
    @endforelse
</section>
