@extends('layout')
@section('title', 'Home')
@section('content')
<h1>Essa é a pagina home</h1>

@if($userType == 'admin')
@include("painel_admin")
@elseif($userType == "editor")
<span style="color:blue">editor</span>
@else
<span style="color: green;">user</span>

@endif
<h1>Número sem formatar: 1000</h1>
<h1>Número formatado: @moeda(1000)</h1>
@endsection
