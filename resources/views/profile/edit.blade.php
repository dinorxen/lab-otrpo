@extends('layouts.app')

@section('title', 'Профиль')
@section('body-class', 'account-page')

@section('content')
    <div class="account-profile mx-auto">
        <h1 class="mb-4">Профиль</h1>
        <div class="row g-4">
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
