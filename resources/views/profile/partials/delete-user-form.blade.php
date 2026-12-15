<section class="account-panel border-danger-subtle p-4" aria-labelledby="profile-delete-title">
    <h2 class="h4 mb-2" id="profile-delete-title">Удаление аккаунта</h2>
    <p class="mb-3">Аккаунт будет удалён навсегда. Ваши страны и исторические факты сохранятся.</p>

    <details @if ($errors->userDeletion->isNotEmpty()) open @endif>
        <summary class="btn btn-outline-danger">Удалить аккаунт</summary>
        <form method="POST" action="{{ route('profile.destroy') }}" class="account-auth mt-3">
            @csrf
            @method('DELETE')
            <x-account-input id="delete-account-password" name="password" label="Подтвердите текущий пароль"
                             type="password" error-bag="userDeletion" autocomplete="current-password" required />
            <button type="submit" class="btn btn-danger mt-3">Подтвердить удаление</button>
        </form>
    </details>
</section>
