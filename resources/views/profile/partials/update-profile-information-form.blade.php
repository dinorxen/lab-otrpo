<section class="account-panel h-100 p-4" aria-labelledby="profile-info-title">
    <h2 class="h4 mb-3" id="profile-info-title">Данные аккаунта</h2>

    @if ($user->username)
        <p class="mb-3">
            <span class="fw-semibold">Имя пользователя</span>
            <span class="text-break ms-1">{{ '@'.$user->username }}</span>
        </p>
    @endif

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success" role="status">Данные профиля сохранены.</div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="d-grid gap-3">
        @csrf
        @method('PATCH')
        <x-account-input name="name" label="Имя" :value="old('name', $user->name)"
                         autocomplete="name" maxlength="255" required />
        <x-account-input name="email" label="Электронная почта" type="email"
                         :value="old('email', $user->email)" autocomplete="email" maxlength="255" required />
        <div>
            <button type="submit" class="btn btn-primary">Сохранить данные</button>
        </div>
    </form>

</section>
