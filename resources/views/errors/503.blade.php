@extends('layout')

@section('title', 'Az adatok nem elérhetők')

@section('content')
    <section class="wrap results">
        <h1>Az adatok nem elérhetők</h1>
        <p>{{ $exception->getMessage() ?: 'Próbálja újra később.' }}</p>
        <a class="back" href="{{ route('names.index') }}">Újra a névjegyzékhez →</a>
    </section>
@endsection
