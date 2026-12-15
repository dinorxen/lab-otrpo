@extends('layouts.auth-form')

@section('title', 'Вход')

@section('auth-form')
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="d-grid gap-3">
        @csrf
        <x-account-input name="email" label="Электронная почта" type="email"
                         :value="old('email')" autocomplete="username" required autofocus />
        <x-account-input name="password" label="Пароль" type="password"
                         autocomplete="current-password" required />

        <div class="form-check">
            <input class="form-check-input" id="remember_me" name="remember" type="checkbox" @checked(old('remember'))>
            <label class="form-check-label" for="remember_me">Запомнить меня</label>
        </div>
        <button type="submit" class="btn btn-primary py-2">Войти</button>
    </form>

    <p class="mb-0 mt-4 pt-3 border-top text-center">
        Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a>
    </p>
@endsection
