@extends('layout')

@section('title', 'Az oldal nem található')

@section('content')
    <section class="wrap results">
        <h1>Az oldal nem található</h1>
        <a class="back" href="{{ route('names.index') }}">← Vissza a névjegyzékhez</a>
    </section>
@endsection
