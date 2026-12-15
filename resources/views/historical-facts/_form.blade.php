@php
    $year = old('year', $fact->year);
    $text = old('text', $fact->text);
    $action = $fact->exists
        ? route('countries.historical-facts.update', [$country, $fact])
        : route('countries.historical-facts.store', $country);
@endphp

<div class="col-lg-8 col-xl-7 mx-auto">
    <a class="d-inline-block mb-3 text-decoration-none" href="{{ $backUrl }}">← К списку фактов</a>
    <form method="POST" enctype="multipart/form-data" action="{{ $action }}"
          class="bg-white rounded-4 shadow-sm p-3 p-md-4">
        @csrf
        @if ($fact->exists)
            @method('PUT')
        @endif

        <div class="border-bottom pb-3 mb-4">
            <div class="d-flex align-items-center gap-2 text-muted mb-2">
                @if ($country->flag_path)
                    <img width="36" class="rounded-1" src="{{ asset('storage/'.$country->flag_path) }}" alt="">
                @endif
                {{ $country->name }}
            </div>
            <h1 class="h3 mb-0">@yield('title')</h1>
        </div>

        <div class="mb-3">
            <label for="year" class="form-label">Год</label>
            <input id="year" name="year" type="number" min="-9999" max="9999" step="1" required
                   class="form-control @error('year') is-invalid @enderror"
                   value="{{ is_scalar($year) ? $year : '' }}" aria-describedby="year-help">
            @error('year')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text" id="year-help">Например, 1861 или −753 для 753 года до н. э. Нулевого года нет.</div>
        </div>

        <div class="mb-3">
            <label for="text" class="form-label">Исторический факт</label>
            <textarea id="text" name="text" rows="6" placeholder="Что произошло в этом году?" maxlength="5000" required
                      class="form-control @error('text') is-invalid @enderror">{{ is_string($text) ? $text : '' }}</textarea>
            @error('text')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="photo" class="form-label">Фотография (необязательно)</label>
            @if ($fact->photo_path)
                <img class="img-fluid rounded d-block mb-2" width="160"
                     src="{{ asset('storage/' . $fact->photo_path) }}" alt="Текущее фото">
            @endif
            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"
                   class="form-control @error('photo') is-invalid @enderror" aria-describedby="photo-help">
            @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text" id="photo-help">JPEG, PNG или WebP до 2 МБ.</div>
        </div>
        <div class="d-flex flex-wrap gap-2 border-top pt-3 mt-4">
            <button type="submit" class="btn btn-primary">{{ $fact->exists ? 'Сохранить' : 'Добавить факт' }}</button>
            <a href="{{ $backUrl }}" class="btn btn-outline-secondary">Отмена</a>
        </div>
    </form>
</div>
