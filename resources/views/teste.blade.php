@extends('layouts.app')

@section('content')

<div class="container">

<h1>Minha primeira página em Laravel!</h1>
<p>Rumo ao desenvolvimento moderno!<p>
<p>Seja bem-vindo {{$nome}}</p>

<hr>

<h2>Disciplinas do curso:</h2>
<ul class="list-group">
@foreach($disciplinas as $disciplina)

    {{-- text-start text-end --}}
    <li class="list-group-item btn btn-primary"> {{$disciplina}} </li>
    
@endforeach
</ul>

<div class="text-center">
<a class="btn btn-primary my-3" href="{{ route ('inicio')}}">Voltar para o inicio</a>
</div>

</div>

@endsection