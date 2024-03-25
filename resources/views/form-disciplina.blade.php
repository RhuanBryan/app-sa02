@extends('layouts.app')

@section('content')

<div class="container">

    <form class="card" action="{{route('atualizar', [ 'disciplina' => $disciplina ] )}}" method="POST">

        @method('PUT')
        @csrf

        <div class="card-header">
            <div class="card-title">
                Editando Disciplina
            </div>
        </div>

        <div class="card-body">
            <div class="form-group">
                <label for="id" class="label-form">ID</label>
                <input type="number" name="id" id="id" class="form-control" value="{{ $disciplina -> id }}" readonly>
            </div>

            <div class="form-group">
                <label for="disciplina" class="label-form">DISCIPLINA</label>
                <input type="text" name="disciplina" id="disciplina" class="form-control" value="{{ $disciplina -> disciplina }}">
            </div>

        </div>

        <div class="card-footer">

            <div class="btn-group">
                <button type="submit" class="btn btn-primary"> Atualizar </button>
                <button type="reset" class="btn btn-danger"> Limpar </button>
            </div>

        </div>

    </form>
</div>

@endsection