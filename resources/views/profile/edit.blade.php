@extends('layouts.app')

@section('title', 'Профиль')
@section('body-class', 'account-page')

@section('content')
    <div class="account-profile mx-auto">
        <h1 class="mb-4">Профиль</h1>
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h4">Токен для API</h2>

                        <form method="POST" action="{{ route('profile.token') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                Создать токен
                            </button>
                        </form>

                        @if (session('api_token'))
                            <p class="mt-3 mb-2">
                                Скопируй токен сейчас — после обновления страницы он исчезнет.
                            </p>

                            <textarea class="form-control" rows="5" readonly>{{ session('api_token') }}</textarea>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                @include('profile.partials.update-profile-information-form')
            </div>
            <div class="col-lg-6">
                @include('profile.partials.update-password-form')
            </div>
            <div class="col-12">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
