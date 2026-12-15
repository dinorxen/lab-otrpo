@extends('layouts.app')

@section('body-class', 'account-page')

@section('content')
    <section class="account-auth account-panel mx-auto p-4 p-md-5" aria-labelledby="auth-title">
        <h1 class="h2 mb-4" id="auth-title">@yield('title')</h1>
        @yield('auth-form')
    </section>
@endsection
