<!doctype html>
<html lang="hu" data-type="software">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="page-type" content="software">
    <meta name="site-kind" content="software">
    <meta name="description" content="Magyar keresztnevek, névnapok és névgyakorisági adatok.">
    <meta name="theme-color" content="#f5f2e9">
    <title>@yield('title', 'Magyar keresztnevek') · Névtár</title>
    <link rel="stylesheet" href="{{ asset('nevtar.css') }}">
</head>
<body>
    <a class="skip" href="#tartalom">Ugrás a tartalomra</a>
    <header class="masthead">
        <div class="wrap masthead-inner">
            <a class="brand" href="{{ route('names.index') }}"><span aria-hidden="true">N</span> Névtár</a>
            <a href="{{ route('names.index') }}">Névjegyzék</a>
        </div>
    </header>
    <main id="tartalom">@yield('content')</main>
    <footer class="wrap footer">Adatforrás <a href="https://magyarnevek.hu/">Magyarnevek.hu</a></footer>
</body>
</html>
