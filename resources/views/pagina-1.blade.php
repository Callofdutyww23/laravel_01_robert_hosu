@extends('layouts.app')

@section('title', 'Pagina 1')

@section('content')
    <h1>Verso Trastevere</h1>
    <p>Attraversa Ponte Sisto e fermati in piazza Trilussa. Da qui, segui via del Moro fino a piazza di Santa Maria in Trastevere.</p>
    <a href="{{ route('pagina2') }}">Scopri Villa Borghese →</a>
@endsection
