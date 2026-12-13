@extends('layouts.app')

@section('title', 'Homepage')

@section('content')
    <h1>Roma a piedi</h1>
    <p>Due passeggiate tra le strade di Roma. La prima segue il fiume fino a Trastevere, la seconda attraversa i giardini di Villa Borghese.</p>
    <a href="{{ route('pagina1') }}">Leggi la passeggiata a Trastevere →</a>
@endsection
