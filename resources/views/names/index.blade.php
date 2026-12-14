@extends('layout')

@section('content')
    <section class="intro" data-enter>
        <div class="wrap intro-inner">
            <div>
                <h1>Magyar keresztnevek</h1>
                <p>A név eredete, névnapjai és gyakorisága egy helyen.</p>
                <form method="get" action="{{ route('names.index') }}">
                    <label for="q">Keresztnév</label>
                    <div class="search">
                        <input id="q" name="q" type="search" value="{{ $query }}" maxlength="80"
                            autocomplete="off" placeholder="pl. Anna" @isset($inputError) aria-describedby="search-error" aria-invalid="true" @endisset>
                        <button type="submit">Név keresése</button>
                    </div>
                    @isset($inputError)
                        <p id="search-error" role="alert">{{ $inputError }}</p>
                    @endisset
                </form>
            </div>
            <span class="letter" aria-hidden="true" data-moment="word-highlight">Áa</span>
        </div>
    </section>
    @unless(isset($inputError))
        <section class="wrap results" id="talalatok">
            <div class="results-heading">
                <h2>{{ $query === '' ? 'Névjegyzék' : 'Találatok – '.$query }}</h2>
                @if($query !== '')
                    <a href="{{ route('names.index') }}">Keresés törlése</a>
                @endif
            </div>
            @if($names)
                <ul class="name-grid">
                    @foreach($names as $item)
                        <li>
                            <a class="name-link" href="{{ route('names.show', ['name' => $item['name']]) }}">
                                <span><strong>{{ $item['name'] }}</strong>
                                @if(in_array((int) ($item['sex'] ?? 0), [1, 2, 3], true))
                                    <small>{{ [1 => 'Férfinév', 2 => 'Női név', 3 => 'Uniszex név'][(int) $item['sex']] }}</small>
                                @endif</span>
                                <span aria-hidden="true">↗</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>{{ $query === '' ? 'Nincs megjeleníthető név.' : 'A keresésre nincs találat.' }}</p>
            @endif
            @if($next || $pageToken)
                <nav class="pagination" aria-label="Lapozás">
                    @if($pageToken)
                        <a href="{{ route('names.index', array_filter(['q' => $query])).'#talalatok' }}">Első oldal</a>
                    @endif
                    @if($next)
                        <a href="{{ route('names.index', array_filter(['q' => $query, 'pageToken' => $next])).'#talalatok' }}">Következő oldal →</a>
                    @endif
                </nav>
            @endif
        </section>
    @endunless
@endsection
