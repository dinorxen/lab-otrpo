@can('restore-country')
    <form method="POST" action="{{ route('countries.restore', $country) }}">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-outline-primary">Восстановить</button>
    </form>
@endcan
@can('force-delete-country')
    <form method="POST" action="{{ route('countries.force-delete', $country) }}"
          data-confirm="Удалить страну {{ $country->name }} навсегда?">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger">Удалить навсегда</button>
    </form>
@endcan
