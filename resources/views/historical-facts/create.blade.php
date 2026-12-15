@extends('layouts.app')

@section('title', 'Добавить исторический факт')

@section('content')
    @include('historical-facts._form', ['backUrl' => route('countries.show', $country).'#historical-facts'])
@endsection
