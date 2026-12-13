<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Taccuino romano</title>
    <link rel="stylesheet" href="{{ asset('css/sito.css') }}">
</head>
<body>
<header>
    <a class="brand" href="{{ route('home') }}">Taccuino romano</a>
    <nav aria-label="Pagine del sito">
        @foreach (['home' => 'Homepage', 'pagina1' => 'Pagina 1', 'pagina2' => 'Pagina 2'] as $name => $label)
            <a href="{{ route($name) }}" @if(request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
</header>
<main>
    @yield('content')
</main>
<footer>Robert Hosu · Taccuino romano</footer>
</body>
</html>
