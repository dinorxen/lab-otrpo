@extends('layouts.auth-form')

@section('title', 'Регистрация')

@section('auth-form')
    <form method="POST" action="{{ route('register') }}" class="d-grid gap-3">
        @csrf
        <x-account-input name="name" label="Имя" :value="old('name')"
                         autocomplete="name" maxlength="255" required autofocus />
        <x-account-input name="username" label="Имя пользователя" :value="old('username')"
                         hint="Латинские буквы, цифры, дефис или подчёркивание."
                         autocomplete="username" maxlength="50" required />
        <x-account-input name="email" label="Электронная почта" type="email" :value="old('email')"
                         autocomplete="email" maxlength="255" required />
        <div class="row g-3">
            <div class="col-sm-6">
                <x-account-input name="password" label="Пароль" type="password"
                                 hint="Не менее 8 символов." autocomplete="new-password" required />
            </div>
            <div class="col-sm-6">
                <x-account-input name="password_confirmation" label="Повторите пароль" type="password"
                                 autocomplete="new-password" required />
            </div>
        </div>
        <button type="submit" class="btn btn-primary py-2">Создать аккаунт</button>
    </form>

    <p class="mb-0 mt-4 pt-3 border-top text-center">
        Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
    </p>
@endsection
