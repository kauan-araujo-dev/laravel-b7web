@extends('layout')
@section('title', $titulo)
@section('content')
<h1>Conheça nosso Servicos</h1>

@for($i = 0; $i < count($services); $i++)

<h2> Item {{$i+1}}:{{$services[$i]['name']}}</h2>
<p>{{$services[$i]['description']}}</p>
@endfor

@endsection
