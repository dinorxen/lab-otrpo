@extends('layouts.app')

@section('title', 'Изменить исторический факт')

@section('content')
    @include('historical-facts._form', ['backUrl' => route('countries.edit', $country).'#saved-country-facts'])
@endsection
