@extends('layout')

@section('title', $record['name'])

@section('content')
    <section class="intro" data-enter>
        <div class="wrap intro-inner">
            <div>
                <a class="back" href="{{ route('names.index') }}">← Vissza a névjegyzékhez</a>
                <h1>{{ $record['name'] }}</h1>
                @if(!empty($record['phonetic']))
                    <p>{{ $record['phonetic'] }}</p>
                @endif
            </div>
            <span class="letter" aria-hidden="true" data-moment="word-highlight">{{ \Illuminate\Support\Str::substr($record['name'], 0, 1) }}</span>
        </div>
    </section>
    <div class="wrap detail">
        <section>
            <h2>A név leírása</h2>
            <p class="description">{{ trim(strip_tags($record['description'] ?? '')) ?: 'Ehhez a névhez nincs leírás.' }}</p>
        </section>
        <section>
            <h2>Névnapok</h2>
            @if($days->isEmpty())
                <p>Ehhez a névhez nincs névnapadat.</p>
            @else
                <ul class="days">
                    @foreach($days as $day)
                        <li><strong>{{ $day['hu'] ?? $day['iso'] }}</strong>
                            @if($day['main'] ?? false)<span>Fő névnap</span>@endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
        <section class="stats">
            <h2>Éves névgyakoriság</h2>
            @if($stats->isEmpty())
                <p>Ehhez a névhez nincs névgyakorisági adat.</p>
            @else
                <table>
                    <thead><tr><th scope="col">Év</th><th scope="col">Első utónévként</th><th scope="col">Második utónévként</th></tr></thead>
                    <tbody>
                        @foreach($stats as $row)
                            <tr>
                                <th scope="row">{{ $row['year'] }}</th>
                                <td>{{ isset($row['first']) ? number_format($row['first'], 0, ',', ' ') : '—' }}</td>
                                <td>{{ isset($row['middle']) ? number_format($row['middle'], 0, ',', ' ') : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    </div>
@endsection
