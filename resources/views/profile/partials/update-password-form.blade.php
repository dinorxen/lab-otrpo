<section class="account-panel h-100 p-4" aria-labelledby="profile-password-title">
    <h2 class="h4 mb-3" id="profile-password-title">Смена пароля</h2>

    @if (session('status') === 'password-updated')
        <div class="alert alert-success" role="status">Пароль обновлён.</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="d-grid gap-3">
        @csrf
        @method('PUT')
        <x-account-input name="current_password" label="Текущий пароль" type="password"
                         error-bag="updatePassword" autocomplete="current-password" required />
        <x-account-input id="new-password" name="password" label="Новый пароль" type="password"
                         error-bag="updatePassword" autocomplete="new-password" required />
        <x-account-input name="password_confirmation" label="Повторите новый пароль" type="password"
                         error-bag="updatePassword" autocomplete="new-password" required />
        <div>
            <button type="submit" class="btn btn-primary">Обновить пароль</button>
        </div>
    </form>
</section>
