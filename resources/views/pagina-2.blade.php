@extends('layouts.app')

@section('title', 'Pagina 2')

@section('content')
    <h1>Nel verde di Villa Borghese</h1>
    <p>Sali da piazza del Popolo alla terrazza del Pincio. Dopo la vista sui tetti, prosegui lungo i viali alberati fino al laghetto.</p>
    <a href="{{ route('home') }}">Torna alla homepage →</a>
@endsection
