@can('restore-country')
    <form method="POST" action="{{ route('countries.restore', $country) }}">
        @csrf
    </form>
@endcan
@can('force-delete-country')
    <form method="POST" action="{{ route('countries.force-delete', $country) }}"
          data-confirm="Удалить страну {{ $country->name }} навсегда?">
        @csrf
    </form>
@endcan
