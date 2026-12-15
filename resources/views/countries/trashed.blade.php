@extends('layouts.app')

@section('title', 'Удалённые страны')

@section('content')
    <h1 class="mb-4">Удалённые страны</h1>
    @if ($countries->isNotEmpty())
        <form id="bulk-trash-form" method="POST" action="{{ route('countries.trashed.bulk') }}">
            @csrf
            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                <label><input type="checkbox" id="select-all-countries"> Выбрать все</label>
                <button type="submit" name="action" value="restore" class="btn btn-outline-primary">Восстановить выбранные</button>
                <button type="submit" name="action" value="delete" class="btn btn-outline-danger"
                        onclick="return confirm('Удалить выбранные страны навсегда?')">Удалить выбранные навсегда</button>
            </div>
        </form>
        @error('countries')
            <div class="alert alert-danger" role="alert">{{ $message }}</div>
        @enderror
    @endif
    <ul class="list-group">
        @forelse ($countries as $country)
            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <label>
                        <input type="checkbox" name="countries[]" value="{{ $country->id }}" form="bulk-trash-form" class="country-checkbox">
                        <strong>{{ $country->name }}</strong>
                    </label>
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
    <script>
        const selectAllCountries = document.getElementById('select-all-countries');
        const countryCheckboxes = document.querySelectorAll('.country-checkbox');

        if (selectAllCountries) {
            selectAllCountries.addEventListener('change', () => {
                countryCheckboxes.forEach(checkbox => checkbox.checked = selectAllCountries.checked);
            });

            countryCheckboxes.forEach(checkbox => checkbox.addEventListener('change', () => {
                const checked = document.querySelectorAll('.country-checkbox:checked').length;
                selectAllCountries.checked = checked === countryCheckboxes.length;
                selectAllCountries.indeterminate = checked > 0 && checked < countryCheckboxes.length;
            }));
        }
    </script>
@endsection
